<!--header-->
<?php require '../config.php';
include('../header.php');

$msg = [];
?>

<div class="h-full flex items-center justify-center py-4 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-sm w-full space-y-4 bg-white p-6 rounded-xl shadow-lg">
        <div>
            <h2 class="mt-2 text-center text-xl font-extrabold text-blue-900">
                Add New User
            </h2>
            <p class="mt-1 text-center text-xs text-gray-600">
                Create a new account for the system
            </p>
        </div>
        <form class="mt-4 space-y-3" action="addUserX.php" method="post">
            <div class="rounded-md shadow-sm -space-y-px">
                <!-- Name -->
                <div class="mb-2">
                    <label for="name" class="block text-xs font-medium text-gray-700 mb-1">Full Name</label>
                    <input id="name" name="name" type="text" required
                        class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                        placeholder="Enter full name">
                </div>

                <!-- Phone -->
                <div class="mb-2">
                    <label for="phone" class="block text-xs font-medium text-gray-700 mb-1">Phone Number</label>
                    <input id="phone" name="phone" type="text" required
                        class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                        placeholder="Enter phone number">
                </div>

                <!-- Email -->
                <div class="mb-2">
                    <label for="email" class="block text-xs font-medium text-gray-700 mb-1">Email Address</label>
                    <input id="email" name="email" type="email" required
                        class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                        placeholder="Enter email address">
                </div>

                <!-- Password -->
                <div class="mb-2 grid grid-cols-2 gap-2">
                    <div>
                        <label for="password" class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                        <input id="password" name="password" type="password" required
                            class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                            placeholder="Password">
                    </div>
                    <div>
                        <label for="password2" class="block text-xs font-medium text-gray-700 mb-1">Confirm</label>
                        <input id="password2" name="password2" type="password" required
                            class="appearance-none relative block w-full px-3 py-1 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 text-xs"
                            placeholder="Confirm Password">
                    </div>
                </div>

                <!-- User Type -->
                <div class="mb-4">
                    <label for="utype" class="block text-xs font-medium text-gray-700 mb-1">User Role</label>
                    <select id="utype" name="utype" required
                        class="block w-full pl-3 pr-8 py-1 text-xs border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-md">
                        <option value="warden">Warden</option>
                        <option value="student">Student</option>
                        <option value="landlord">Landlord</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div>
                <button type="submit" name="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-md transition duration-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-blue-500 group-hover:text-blue-400" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path
                                d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0 1 1 0 002 0zM18 9a1 1 0 11-2 0 1 1 0 012 0z" />
                        </svg>
                    </span>
                    Create User
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] == 'success'): ?>
            Swal.fire({
                icon: 'success',
                title: 'User Created!',
                text: 'The new user has been successfully registered.',
                confirmButtonColor: '#2563eb'
            });
        <?php elseif ($_GET['status'] == 'error' && isset($_GET['msg'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Registration Failed',
                text: '<?php echo htmlspecialchars(urldecode($_GET['msg'])); ?>',
                confirmButtonColor: '#2563eb'
            });
        <?php endif; ?>
    <?php endif; ?>
</script>

<!--footer-->
<?php
include('../footer.php');
?>