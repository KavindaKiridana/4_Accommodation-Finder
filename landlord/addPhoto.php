<?php
include('../header.php');

//find the accommodation id - handled in backend via session usually
?>

<div class="h-full flex flex-col items-center justify-center py-4 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-sm w-full space-y-4 bg-white p-6 rounded-xl shadow-lg">
        <div>
            <h2 class="mt-2 text-center text-xl font-extrabold text-blue-900">
                Upload Photos
            </h2>
            <p class="mt-1 text-center text-xs text-gray-600">
                Add photos to your accommodation listing.
            </p>
        </div>

        <form class="mt-4 space-y-3" action="addPhotoX.php" method="post" enctype="multipart/form-data">
            <div class="flex items-center justify-center w-full">
                <label for="dropzone-file"
                    class="flex flex-col items-center justify-center w-full h-32 border-2 border-blue-300 border-dashed rounded-lg cursor-pointer bg-blue-50 hover:bg-blue-100 transition-colors duration-200">
                    <div class="flex flex-col items-center justify-center pt-2 pb-3">
                        <svg class="w-8 h-8 mb-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                            </path>
                        </svg>
                        <p class="mb-1 text-sm text-gray-500"><span class="font-semibold">Click to upload</span></p>
                        <p class="text-xs text-gray-500">MAX. 800x400px</p>
                    </div>
                    <input id="dropzone-file" name="file" type="file" class="hidden" required
                        onchange="updateFileName(this)" />
                </label>
            </div>
            <p id="file-name" class="text-center text-xs text-gray-600 h-4"></p>

            <div class="space-y-3">
                <button type="submit" name="submit" value="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-md transition duration-200">
                    Upload Photo
                </button>

                <div class="flex justify-between items-center mt-2">
                    <a href="addPlace.php" class="text-xs text-gray-500 hover:text-gray-700 font-medium">
                        &larr; Back
                    </a>
                    <a href="view.php" class="text-xs text-blue-600 hover:text-blue-500 font-medium">
                        Finish & View &rarr;
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function updateFileName(input) {
        const fileName = input.files[0]?.name;
        document.getElementById('file-name').textContent = fileName ? 'Selected: ' + fileName : '';
    }
</script>

<!--footer-->
<?php
include('../footer.php');
?>