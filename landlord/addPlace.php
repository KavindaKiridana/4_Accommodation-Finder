<?php
include('../header.php');

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    //JS code for event handler
    $hasError = false;
}
?>

<div class="h-full flex flex-col items-center justify-center py-4 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-sm w-full space-y-4 bg-white p-6 rounded-xl shadow-lg">
        <div>
            <h2 class="mt-2 text-center text-xl font-extrabold text-blue-900">
                Add New Place
            </h2>
            <p class="mt-1 text-center text-xs text-gray-600">
                Add details for your new accommodation listing.
            </p>
        </div>

        <form class="mt-4 space-y-3" action="addPlaceX.php" method="post">
            <div class="rounded-md shadow-sm -space-y-px">
                <!-- Title -->
                <div class="mb-2">
                    <label for="title" class="block text-xs font-medium text-gray-700 mb-1">Title</label>
                    <input id="title" name="title" type="text" required
                        class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                        placeholder="e.g. Luxury Apartment near Campus">
                </div>

                <!-- Description -->
                <div class="mb-2">
                    <label for="detail" class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="detail" name="detail" required rows="3"
                        class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                        placeholder="Describe the place..."></textarea>
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <label for="address" class="block text-xs font-medium text-gray-700 mb-1">Address</label>
                    <input id="address" name="address" type="text" required
                        class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                        placeholder="Enter full address">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <a href="home.php" class="text-xs font-medium text-blue-600 hover:text-blue-500">
                    &larr; Back to Dashboard
                </a>
                <button type="submit" name="submit"
                    class="group relative flex justify-center py-2 px-4 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-md transition duration-200">
                    Next Step
                </button>
            </div>
        </form>
    </div>
</div>

<!--footer-->
<?php
include('../footer.php');
?>