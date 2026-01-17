<!--header-->
<?php
require '../config.php';
$hasError = true;
include('../header.php');

if (isset($_GET["accommodation_id"])) {
    $rentId = $_GET["accommodation_id"];
} else {
    $hasError = false;
}
?>

<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <?php
    if ($hasError) {
        $query = "SELECT title, description, address, approve 
            FROM rent 
            WHERE accommodation_id = '$rentId' 
            AND (approve='approved' OR approve='pending')";
        $result = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            ?>

            <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header Section -->
                <div class="bg-gradient-to-r from-blue-900 to-blue-700 px-8 py-6">
                    <h3 class="text-3xl font-bold text-white tracking-wide">Review Application</h3>
                    <p class="text-blue-200 mt-2">Approve or reject this accommodation listing.</p>
                </div>

                <div class="p-8">
                    <div class="flex flex-col md:flex-row justify-between gap-8">
                        <!-- Details Section -->
                        <div class="flex-1 space-y-6">
                            <h2 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($row['title']); ?></h2>

                            <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                                <h4 class="text-lg font-semibold text-blue-900 mb-2">Description</h4>
                                <p class="text-gray-700 leading-relaxed">
                                    <?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                            </div>

                            <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Address</h4>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <?php echo htmlspecialchars($row['address']); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Action Section -->
                        <div class="md:w-1/3 flex flex-col justify-start space-y-4">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 w-full">
                                <h4 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Approval Decision</h4>

                                <form id="approvalForm" action="reserve.php?id=<?php echo $rentId ?>" method="post"
                                    class="w-full space-y-4">
                                    <div>
                                        <label for="approve" class="block text-sm font-medium text-gray-700 mb-2">Select
                                            Status</label>
                                        <select name="approve" id="approve"
                                            class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md bg-gray-50 border">
                                            <option value="approved">Approved</option>
                                            <option value="rejected">Rejected</option>
                                        </select>
                                    </div>

                                    <button type="submit" name="submit"
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300 ease-in-out">
                                        Save Decision
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Gallery Section -->
                    <div class="mt-12">
                        <h4 class="text-2xl font-bold text-gray-800 mb-6 border-b-2 border-blue-100 pb-2 inline-block">Photo
                            Gallery</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                            <?php
                            $sql = "SELECT * FROM img WHERE accommodation_id='$rentId'";
                            $result_img = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result_img) > 0) {
                                while ($row_img = mysqli_fetch_assoc($result_img)) {
                                    ?>
                                    <div class="relative group overflow-hidden rounded-xl shadow-md h-64 bg-gray-200">
                                        <img src="../landlord/img/<?php echo htmlspecialchars($row_img['img']); ?>"
                                            alt="Accommodation Image"
                                            class="object-cover w-full h-full transform group-hover:scale-110 transition-transform duration-500 ease-out">
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<p class="col-span-full text-gray-500 italic">No images available.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.getElementById('approvalForm').addEventListener('submit', function (e) {
                    e.preventDefault();

                    const status = document.getElementById('approve').value;
                    const isApproved = status === 'approved';

                    Swal.fire({
                        title: 'Confirm Decision',
                        text: `Are you sure you want to mark this property as ${status.toUpperCase()}?`,
                        icon: isApproved ? 'success' : 'warning',
                        showCancelButton: true,
                        confirmButtonColor: isApproved ? '#2563eb' : '#dc2626',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, Save it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            </script>

            <?php
        } else {
            echo '<div class="max-w-2xl mx-auto bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded shadow" role="alert">
                    <p class="font-bold">Notice</p>
                    <p>Details not found.</p>
                  </div>';
        }
    } else {
        echo '<div class="max-w-2xl mx-auto bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow" role="alert">
                <p class="font-bold">Error</p>
                <p>No accommodation ID provided.</p>
              </div>';
    }
    ?>
</div>

<!--footer-->
<?php
include('../footer.php');
?>