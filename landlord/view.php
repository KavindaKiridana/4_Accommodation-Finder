<!--header-->
<?php include('../header.php');
require '../config.php';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    //echo "<script>alert('An error occurred while session');</script>";
    //JS code for event handler
    $hasError = false;
}
?>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-blue-900">My Listings</h2>
            <a href="addPlace.php"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-300">
                + Add New Place
            </a>
        </div>

        <div class="overflow-x-auto">
            <table id="listingTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-900 to-blue-800 text-white">
                        <th class="py-4 px-6 rounded-tl-lg font-semibold tracking-wide">#</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Title</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Details</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Address</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Status</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Images</th>
                        <th class="py-4 px-6 rounded-tr-lg font-semibold tracking-wide">Action</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php
                    if ($hasError) {
                        $x = 1;
                        $row1s = mysqli_query($conn, "select * from rent where landlord_id='$user_id'");
                        foreach ($row1s as $row1) {
                            $approveStatus = strtolower($row1['approve']);
                            $badgeColor = 'bg-gray-100 text-gray-800';
                            if ($approveStatus == 'approved')
                                $badgeColor = 'bg-green-100 text-green-800';
                            if ($approveStatus == 'rejected')
                                $badgeColor = 'bg-red-100 text-red-800';
                            if ($approveStatus == 'pending')
                                $badgeColor = 'bg-yellow-100 text-yellow-800';
                            ?>
                            <tr class="hover:bg-blue-50 transition-colors border-b border-gray-100">
                                <td class="py-4 px-6"><?php echo $x; ?></td>
                                <td class="py-4 px-6 font-medium text-gray-900"><?php echo htmlspecialchars($row1['title']); ?>
                                </td>
                                <td class="py-4 px-6 text-sm"><?php echo htmlspecialchars($row1['description']); ?></td>
                                <td class="py-4 px-6 text-sm"><?php echo htmlspecialchars($row1['address']); ?></td>
                                <td class="py-4 px-6">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $badgeColor; ?>">
                                        <?php echo ucfirst($approveStatus); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex -space-x-2 overflow-hidden">
                                        <?php
                                        $accommodation_id = $row1['accommodation_id'];
                                        $row2s = mysqli_query($conn, "select * from img where accommodation_id='$accommodation_id' LIMIT 3");
                                        foreach ($row2s as $row2) { ?>
                                            <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white object-cover"
                                                src="img/<?php echo $row2['img']; ?>" alt="Image">
                                        <?php } ?>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <form action="delete.php?id=<?php echo $row1['accommodation_id']; ?>" method="post"
                                        class="delete-form">
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded shadow hover:shadow-md transition duration-200">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                            $x++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#listingTable').DataTable({
            responsive: true,
            language: {
                search: "Search Listings:",
                lengthMenu: "Display _MENU_ listings",
                emptyTable: "No listings found"
            },
            drawCallback: function () {
                $('.dataTables_length select').addClass('border border-gray-300 rounded-md px-3 py-1 focus:ring-blue-500 focus:border-blue-500');
                $('.dataTables_filter input').addClass('border border-gray-300 rounded-md px-3 py-1 ml-2 focus:ring-blue-500 focus:border-blue-500');
            }
        });

        $('body').on('submit', '.delete-form', function (e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this! This record will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

<!--footer-->
<?php
include('../footer.php');
?>