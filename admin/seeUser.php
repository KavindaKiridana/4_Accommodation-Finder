<?php
include('../header.php');
require '../config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-blue-900">User Management</h2>
        </div>

        <div class="overflow-x-auto">
            <table id="usersTable" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-900 to-blue-800 text-white">
                        <th class="py-4 px-6 rounded-tl-lg font-semibold tracking-wide">#</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Username</th>
                        <th class="py-4 px-6 font-semibold tracking-wide">Email</th>
                        <th class="py-4 px-6 rounded-tr-lg font-semibold tracking-wide">Role</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php
                    // Fetch all users from the database
                    $query = "SELECT * FROM user ORDER BY user_id DESC";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        $counter = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Determine the badge color based on user role
                            $roleBadgeClass = '';
                            $role = strtolower($row['utype']);
                            switch ($role) {
                                case 'admin':
                                    $roleBadgeClass = 'bg-red-100 text-red-800 border border-red-200';
                                    break;
                                case 'landlord':
                                    $roleBadgeClass = 'bg-green-100 text-green-800 border border-green-200';
                                    break;
                                case 'warden':
                                    $roleBadgeClass = 'bg-yellow-100 text-yellow-800 border border-yellow-200';
                                    break;
                                default:
                                    $roleBadgeClass = 'bg-blue-100 text-blue-800 border border-blue-200';
                                    break;
                            }
                            ?>
                            <tr class="hover:bg-blue-50 transition-colors border-b border-gray-100">
                                <td class="py-4 px-6"><?php echo $counter++; ?></td>
                                <td class="py-4 px-6 font-medium text-gray-900">
                                    <?php echo htmlspecialchars($row['username']); ?></td>
                                <td class="py-4 px-6"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td class="py-4 px-6">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $roleBadgeClass; ?>">
                                        <?php echo ucfirst(htmlspecialchars($row['utype'])); ?>
                                    </span>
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
        $('#usersTable').DataTable({
            responsive: true,
            language: {
                search: "Search:",
                lengthMenu: "Display _MENU_ users",
                info: "Showing _START_ to _END_ of _TOTAL_ users",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "→",
                    previous: "←"
                }
            },
            drawCallback: function () {
                // Optional: apply Tailwind classes to DataTables elements if needed
                $('.dataTables_length select').addClass('border border-gray-300 rounded-md px-3 py-1 focus:ring-blue-500 focus:border-blue-500');
                $('.dataTables_filter input').addClass('border border-gray-300 rounded-md px-3 py-1 ml-2 focus:ring-blue-500 focus:border-blue-500');
            }
        });
    });
</script>

<?php include('../footer.php'); ?>