try {
    $admin = App\Models\User::firstOrNew(['email' => 'admin@huntrix.com']);
    $admin->name = 'Admin Huntrix';
    $admin->role = 'admin';
    $admin->password = bcrypt('admin123');
    $admin->save();
    echo "Admin user reset/created successfully.\n";

    $user = App\Models\User::firstOrNew(['email' => 'user@example.com']);
    $user->name = 'User';
    $user->role = 'user';
    $user->password = bcrypt('password');
    $user->save();
    echo "Regular user reset/created successfully.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
exit();
