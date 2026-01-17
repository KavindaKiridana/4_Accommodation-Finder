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
                <div class="bg-gradient-to-r from-blue-800 to-blue-600 px-8 py-6">
                    <h3 class="text-3xl font-bold text-white tracking-wide"><?php echo htmlspecialchars($row['title']); ?></h3>
                </div>

                <div class="p-8">
                    <div class="flex flex-col md:flex-row justify-between gap-8">
                        <!-- Details Section -->
                        <div class="flex-1 space-y-6">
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
                        <div class="md:w-1/3 flex flex-col items-center justify-start space-y-4">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 w-full text-center">
                                <h4 class="text-xl font-bold text-gray-800 mb-4">Interested?</h4>
                                <p class="text-sm text-gray-500 mb-6">Send an order request to the landlord now.</p>
                                <form id="orderForm" action="reserve.php?id=<?php echo $rentId ?>" method="post" class="w-full">
                                    <button type="submit" name="submit"
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1 flex items-center justify-center">
                                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Send Order Request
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
                                        <div
                                            class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-opacity duration-300">
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<p class="col-span-full text-gray-500 italic">No images available for this property.</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.getElementById('orderForm').addEventListener('submit', function (e) {
                    e.preventDefault(); // Stop default submission

                    Swal.fire({
                        title: 'Confirm Order',
                        text: "Are you sure you want to send a reservation request for this property?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#2563eb', // blue-600
                        cancelButtonColor: '#dc2626', // red-600
                        confirmButtonText: 'Yes, Send Request!',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit(); // Submit the form

                            // Optional: Show loading state or success message immediately?
                            // But since it submits, the page will reload/redirect.
                        }
                    });
                });
            </script>

            <?php
        } else {
            echo '<div class="max-w-2xl mx-auto bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded shadow" role="alert">
                    <p class="font-bold">Notice</p>
                    <p>Details not found or not approved.</p>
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