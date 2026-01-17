<?php
//require '../config.php';
session_start();
$hasError = true;
if (isset($_SESSION['user_type']) && !empty($_SESSION['user_type'])) {
    $usertype = $_SESSION['user_type'];
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Accommodation Finder</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blue: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        }
                    }
                }
            }
        }
    </script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <!-- DataTables Styling for Tailwind (Optional but good) -->
    <style>
        /* Custom overrides for DataTables to play nice with Tailwind if needed */
        .dataTables_wrapper .dataTables_length select {
            padding-right: 2rem;
            background-image: none;
        }
    </style>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col font-sans">

    <nav class="bg-blue-900 text-white shadow-lg fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-8">
            <div class="flex items-center justify-between h-12">
                <!-- Logo / Welcome Msg -->
                <div class="flex-shrink-0 flex items-center">
                    <span class="font-bold text-lg tracking-wide">
                        <?php
                        if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
                            $username = $_SESSION['username'];
                            echo "Welcome, " . htmlspecialchars($username) . "!";
                        } else {
                            echo "Not logged in";
                        }
                        ?>
                    </span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-2">
                        <?php
                        if (isset($usertype)) {
                            switch ($usertype) {
                                case "admin":
                                    require 'config.php';
                                    echo '<a href="../admin/addUser.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Add User</a>';
                                    echo '<a href="../admin/manage.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Manage Account</a>';
                                    echo '<a href="../admin/seeUser.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">See Users</a>';
                                    break;
                                case "student":
                                    echo '<a href="../student/home.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">View Places</a>';
                                    echo '<a href="../student/manage.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Manage Account</a>';
                                    break;
                                case "warden":
                                    echo '<a href="../warden/home.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">View Accommodation</a>';
                                    echo '<a href="../warden/addUser.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Add User</a>';
                                    echo '<a href="../warden/manage.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Manage Account</a>';
                                    echo '<a href="../warden/seeUser.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">See Users</a>';
                                    break;
                                case "landlord":
                                    echo '<a href="view.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">View Places</a>';
                                    echo '<a href="addPlace.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Add Places</a>';
                                    echo '<a href="orders.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Reservations</a>';
                                    echo '<a href="manage.php" class="hover:bg-blue-800 px-2 py-1 rounded-md text-xs font-medium transition-colors">Manage Account</a>';
                                    break;
                            }
                        }
                        ?>
                        <form class="inline-block ml-2" role="search" method="post"
                            onsubmit="return handleLogout(event)">
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-xs font-medium transition-colors duration-200">Logout</button>
                        </form>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="-mr-2 flex md:hidden">
                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                        class="bg-blue-800 inline-flex items-center justify-center p-1 rounded-md text-gray-200 hover:text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-blue-800 focus:ring-white"
                        aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu, show/hide based on menu state. -->
        <div class="hidden md:hidden bg-blue-900" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <?php
                if (isset($usertype)) {
                    switch ($usertype) {
                        case "admin":
                            echo '<a href="../admin/addUser.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Add User</a>';
                            echo '<a href="../admin/manage.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Manage Account</a>';
                            echo '<a href="../admin/seeUser.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">See Users</a>';
                            break;
                        case "student":
                            echo '<a href="../student/home.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">View Places</a>';
                            echo '<a href="../student/manage.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Manage Account</a>';
                            break;
                        case "warden":
                            echo '<a href="../warden/home.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">View Accommodation</a>';
                            echo '<a href="../warden/addUser.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Add User</a>';
                            echo '<a href="../warden/manage.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Manage Account</a>';
                            echo '<a href="../warden/seeUser.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">See Users</a>';
                            break;
                        case "landlord":
                            echo '<a href="view.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">View Places</a>';
                            echo '<a href="addPlace.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Add Places</a>';
                            echo '<a href="orders.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Reservations</a>';
                            echo '<a href="manage.php" class="text-gray-300 hover:bg-blue-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Manage Account</a>';
                            break;
                    }
                }
                ?>
                <form class="block px-3 py-2" role="search" method="post" onsubmit="return handleLogout(event)">
                    <button type="submit"
                        class="w-full text-left text-gray-300 hover:bg-red-700 hover:text-white block px-3 py-2 rounded-md text-sm font-medium">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <script>
        function handleLogout(event) {
            event.preventDefault();
            const form = event.target;

            // Try the first path
            fetch('../logout.php')
                .then(response => {
                    if (response.ok) {
                        form.action = '../logout.php';
                    } else {
                        form.action = 'logout.php';
                    }
                    form.submit();
                })
                .catch(() => {
                    form.action = 'logout.php';
                    form.submit();
                });

            return false;
        }
    </script>

    <div class="h-12"><!-- Spacer for fixed navbar --></div>

    <main class="flex-grow container mx-auto px-2 sm:px-4 lg:px-6 py-4 overflow-hidden h-full">
        <!--your main content start-->