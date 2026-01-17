<!--header-->
<?php include('../header.php');
require '../config.php';
$msg = [];
?>

<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight sm:text-4xl">
                Account Management
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                Update your security credentials and profile information.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Change Password Card -->
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="px-6 py-8 bg-white sm:p-10">
                    <div class="flex items-center justify-center mb-6">
                        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-center text-xl font-bold text-gray-900 mb-6">Change Password</h3>

                    <form action="manageX.php" method="post" id="passwordForm" class="space-y-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Current
                                Password</label>
                            <input type="password" name="password" id="password" required
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Enter current password">
                        </div>
                        <div>
                            <label for="password2" class="block text-sm font-medium text-gray-700 mb-1">New
                                Password</label>
                            <input type="password" name="password2" id="password2" required
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Enter new password">
                        </div>
                        <div>
                            <label for="password3" class="block text-sm font-medium text-gray-700 mb-1">Confirm New
                                Password</label>
                            <input type="password" name="password3" id="password3" required
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Confirm new password">
                        </div>

                        <input type="hidden" name="action" value="change_password">

                        <button type="submit" name="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Username Card -->
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="px-6 py-8 bg-white sm:p-10">
                    <div class="flex items-center justify-center mb-6">
                        <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-center text-xl font-bold text-gray-900 mb-6">Change Username</h3>

                    <form action="manageX.php" method="post" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">New Username</label>
                            <input type="text" name="name" id="name" required
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Enter new username">
                        </div>

                        <input type="hidden" name="action" value="change_username">

                        <button type="submit" name="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                            Update Username
                        </button>
                    </form>
                </div>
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