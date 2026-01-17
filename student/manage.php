<!--header-->
<?php include('../header.php');
require '../config.php';
$msg = [];
?>

<div class="h-full py-4 px-4 sm:px-6 lg:px-8 bg-gray-50 flex items-center justify-center">
    <div class="max-w-4xl w-full">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-extrabold text-blue-900 tracking-tight sm:text-3xl">
                Account Management
            </h2>
            <p class="mt-2 text-sm text-gray-500">
                Update your security credentials and profile information.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Change Password Card -->
            <div class="bg-white px-4 py-5 shadow-lg rounded-xl border border-gray-100 sm:px-6">
                <div class="flex items-center justify-center mb-4">
                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-center text-lg font-bold text-gray-900 mb-4">Change Password</h3>

                <form action="manageX.php" method="post" id="passwordForm" class="space-y-4">
                    <div>
                        <label for="password" class="block text-xs font-medium text-gray-700 mb-1">Current
                            Password</label>
                        <input type="password" name="password" id="password" required
                            class="appearance-none block w-full px-3 py-1 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-xs"
                            placeholder="Current password">
                    </div>
                    <div>
                        <label for="password2" class="block text-xs font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" name="password2" id="password2" required
                            class="appearance-none block w-full px-3 py-1 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-xs"
                            placeholder="New password">
                    </div>
                    <div>
                        <label for="password3" class="block text-xs font-medium text-gray-700 mb-1">Confirm
                            Password</label>
                        <input type="password" name="password3" id="password3" required
                            class="appearance-none block w-full px-3 py-1 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-xs"
                            placeholder="Confirm password">
                    </div>

                    <input type="hidden" name="action" value="change_password">

                    <button type="submit" name="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        Update Password
                    </button>
                </form>
            </div>

            <!-- Change Username Card -->
            <div class="bg-white px-4 py-5 shadow-lg rounded-xl border border-gray-100 sm:px-6">
                <div class="flex items-center justify-center mb-4">
                    <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                        <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-center text-lg font-bold text-gray-900 mb-4">Change Username</h3>

                <form action="manageX.php" method="post" class="space-y-4">
                    <div>
                        <label for="name" class="block text-xs font-medium text-gray-700 mb-1">New Username</label>
                        <input type="text" name="name" id="name" required
                            class="appearance-none block w-full px-3 py-1 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-xs"
                            placeholder="Enter new username">
                    </div>

                    <input type="hidden" name="action" value="change_username">

                    <button type="submit" name="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-xs font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                        Update Username
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('passwordForm').addEventListener('submit', function (e) {
        var password2 = document.getElementById('password2').value;
        var password3 = document.getElementById('password3').value;

        if (password2 !== password3) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Password Mismatch',
                text: 'The new password and confirmation password do not match.',
                confirmButtonColor: '#2563eb'
            });
        }
    });
</script>

<!--footer-->
<?php
include('../footer.php');
?>