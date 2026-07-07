<?php

namespace Database\Seeders;

use App\Models\Permission;

use App\Models\Role;

use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin', 'description' => 'Full access to all features']);
        $editorRole = Role::create(['name' => 'Editor', 'slug' => 'editor', 'description' => 'Can manage posts, categories, tags, and comments']);
        $authorRole = Role::create(['name' => 'Author', 'slug' => 'author', 'description' => 'Can create and manage own posts']);
        $subscriberRole = Role::create(['name' => 'Subscriber', 'slug' => 'subscriber', 'description' => 'Can comment and manage own profile']);

        // Create Permissions
        $permissions = [
            'manage_users' => 'Manage system users',
            'manage_roles' => 'Manage roles and permissions',
            'manage_posts' => 'Manage all posts',
            'manage_own_posts' => 'Manage own posts',
            'manage_categories' => 'Manage categories',
            'manage_tags' => 'Manage tags',
            'manage_comments' => 'Manage comments',
            'manage_newsletter' => 'Manage newsletter subscribers',
            'manage_settings' => 'Manage system settings',
            'view_dashboard' => 'View admin dashboard',
        ];

        foreach ($permissions as $slug => $name) {
            Permission::create(['name' => $name, 'slug' => $slug]);
        }

        // Assign Permissions to Roles
        $adminRole->permissions()->sync(Permission::all()->pluck('id'));
        
        $editorPermissions = Permission::whereIn('slug', ['manage_posts', 'manage_categories', 'manage_tags', 'manage_comments', 'view_dashboard'])->get();
        $editorRole->permissions()->sync($editorPermissions);

        $authorPermissions = Permission::whereIn('slug', ['manage_own_posts', 'manage_tags', 'view_dashboard'])->get();
        $authorRole->permissions()->sync($authorPermissions);
    }
}