<!--header-->
<?php
require '../config.php';
include('../header.php');

if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
} else {
    $hasError = false;
}
?>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-blue-900">Reservation Requests</h2>
        </div>

        <div class="overflow-x-auto">
            <table id="ordersTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-900 to-blue-800 text-white">
                        <th class="py-4 px-6 rounded-tl-lg font-semibold tracking-wide">Time</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Name</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Email</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Phone</th>
                        <th class="py-4 px-6 rounded-tr-lg font-semibold tracking-wide">Status / Action</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php
                    if ($hasError) {
                        $sql = "SELECT u.username, u.email, u.phone, o.reservation_date, o.status, o.order_id
                                FROM `user` u
                                JOIN rent r ON u.user_id = r.landlord_id
                                JOIN ordertable o ON r.accommodation_id = o.accommodation_id
                                WHERE r.landlord_id = $userId";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Determine status color
                            $status = strtolower($row['status']);
                            $statusColor = 'bg-blue-600 hover:bg-blue-700';
                            if ($status == 'accepted')
                                $statusColor = 'bg-green-600 hover:bg-green-700';
                            if ($status == 'rejected')
                                $statusColor = 'bg-red-600 hover:bg-red-700';

                            // Check if action is needed (usually 'pending' items are actionable)
                            $isPending = ($status == 'pending');
                            ?>
                            <tr class="hover:bg-blue-50 transition-colors border-b border-gray-100">
                                <td class="py-4 px-6"><?php echo htmlspecialchars($row['reservation_date']); ?></td>
                                <td class="py-4 px-6 font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['username']); ?></td>
                                <td class="py-4 px-6"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td class="py-4 px-6"><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td class="py-4 px-6">
                                    <form action="orderLink.php?id=<?php echo $row['order_id']; ?>" method="post"
                                        class="status-form">
                                        <button type="submit"
                                            class="w-full text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-300 transform hover:-translate-y-0.5 <?php echo $statusColor; ?>"
                                            data-current-status="<?php echo $status; ?>">
                                            <?php echo ucfirst($status); ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php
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
        $('#ordersTable').DataTable({
            responsive: true,
            language: {
                search: "Search Requests:",
                lengthMenu: "Display _MENU_ requests",
                emptyTable: "No reservations found"
            },
            drawCallback: function () {
                $('.dataTables_length select').addClass('border border-gray-300 rounded-md px-3 py-1 focus:ring-blue-500 focus:border-blue-500');
                $('.dataTables_filter input').addClass('border border-gray-300 rounded-md px-3 py-1 ml-2 focus:ring-blue-500 focus:border-blue-500');
            }
        });

        // Delegate submit event for forms inside the table (DataTables might redraw DOM)
        // Note: We use body delegation because DataTables pagination might remove/add elements
        $('body').on('submit', '.status-form', function (e) {
            e.preventDefault();
            const form = this;
            const btn = $(form).find('button');
            const currentStatus = btn.data('current-status');

            // If already accepted/rejected, maybe we shouldn't prompt or should warn?
            // Assuming clicking the button toggles or processes the order.

            Swal.fire({
                title: 'Process Reservation?',
                text: `Current status is "${currentStatus}". Do you want to proceed with updating this reservation?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!'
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