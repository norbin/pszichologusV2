<?php

namespace Database\Seeders;

use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $tenants = '[]';
        $users = '[]';
        $userTenantPivot = '[]';
        $rolesWithPermissions = '[{"name":"admin","guard_name":"web","permissions":["Create:Article","Create:Event","Create:FeatureImage","Create:Home","Create:Menu","Create:Page","Create:Review","Create:Role","Create:ServiceCost","Create:User","Delete:Article","Delete:Event","Delete:FeatureImage","Delete:Home","Delete:Menu","Delete:Page","Delete:Review","Delete:Role","Delete:ServiceCost","Delete:User","DeleteAny:Article","DeleteAny:Event","DeleteAny:FeatureImage","DeleteAny:Home","DeleteAny:Menu","DeleteAny:Page","DeleteAny:Review","DeleteAny:Role","DeleteAny:ServiceCost","DeleteAny:User","ForceDelete:Article","ForceDelete:Event","ForceDelete:FeatureImage","ForceDelete:Home","ForceDelete:Menu","ForceDelete:Page","ForceDelete:Review","ForceDelete:Role","ForceDelete:ServiceCost","ForceDelete:User","ForceDeleteAny:Article","ForceDeleteAny:Event","ForceDeleteAny:FeatureImage","ForceDeleteAny:Home","ForceDeleteAny:Menu","ForceDeleteAny:Page","ForceDeleteAny:Review","ForceDeleteAny:Role","ForceDeleteAny:ServiceCost","ForceDeleteAny:User","Reorder:Article","Reorder:Event","Reorder:FeatureImage","Reorder:Home","Reorder:Menu","Reorder:Page","Reorder:Review","Reorder:Role","Reorder:ServiceCost","Reorder:User","Replicate:Article","Replicate:Event","Replicate:FeatureImage","Replicate:Home","Replicate:Menu","Replicate:Page","Replicate:Review","Replicate:Role","Replicate:ServiceCost","Replicate:User","Restore:Article","Restore:Event","Restore:FeatureImage","Restore:Home","Restore:Menu","Restore:Page","Restore:Review","Restore:Role","Restore:ServiceCost","Restore:User","RestoreAny:Article","RestoreAny:Event","RestoreAny:FeatureImage","RestoreAny:Home","RestoreAny:Menu","RestoreAny:Page","RestoreAny:Review","RestoreAny:Role","RestoreAny:ServiceCost","RestoreAny:User","Update:Article","Update:Event","Update:FeatureImage","Update:Home","Update:Menu","Update:Page","Update:Review","Update:Role","Update:ServiceCost","Update:User","View:AccountWidget","View:Article","View:ArticleStatsOverview","View:Event","View:EventCountsChart","View:FeatureImage","View:Home","View:Menu","View:Page","View:PageWidget","View:Review","View:ReviewStatsOverview","View:Role","View:ServiceCost","View:User","ViewAny:Article","ViewAny:Event","ViewAny:FeatureImage","ViewAny:Home","ViewAny:Menu","ViewAny:Page","ViewAny:Review","ViewAny:Role","ViewAny:ServiceCost","ViewAny:User"]}]';
        $directPermissions = '[]';

        // 1. Seed tenants first (if present)
        if (! blank($tenants) && $tenants !== '[]') {
            static::seedTenants($tenants);
        }

        // 2. Seed roles with permissions
        static::makeRolesWithPermissions($rolesWithPermissions);

        // 3. Seed direct permissions
        static::makeDirectPermissions($directPermissions);

        // 4. Seed users with their roles/permissions (if present)
        if (! blank($users) && $users !== '[]') {
            static::seedUsers($users);
        }

        // 5. Seed user-tenant pivot (if present)
        if (! blank($userTenantPivot) && $userTenantPivot !== '[]') {
            static::seedUserTenantPivot($userTenantPivot);
        }

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function seedTenants(string $tenants): void
    {
        if (blank($tenantData = json_decode($tenants, true))) {
            return;
        }

        $tenantModel = '';
        if (blank($tenantModel)) {
            return;
        }

        foreach ($tenantData as $tenant) {
            $tenantModel::firstOrCreate(
                ['id' => $tenant['id']],
                $tenant
            );
        }
    }

    protected static function seedUsers(string $users): void
    {
        if (blank($userData = json_decode($users, true))) {
            return;
        }

        $userModel = 'App\Models\User';
        $tenancyEnabled = false;

        foreach ($userData as $data) {
            // Extract role/permission data before creating user
            $roles = $data['roles'] ?? [];
            $permissions = $data['permissions'] ?? [];
            $tenantRoles = $data['tenant_roles'] ?? [];
            $tenantPermissions = $data['tenant_permissions'] ?? [];
            unset($data['roles'], $data['permissions'], $data['tenant_roles'], $data['tenant_permissions']);

            $user = $userModel::firstOrCreate(
                ['email' => $data['email']],
                $data
            );

            // Handle tenancy mode - sync roles/permissions per tenant
            if ($tenancyEnabled && (! empty($tenantRoles) || ! empty($tenantPermissions))) {
                foreach ($tenantRoles as $tenantId => $roleNames) {
                    $contextId = $tenantId === '_global' ? null : $tenantId;
                    setPermissionsTeamId($contextId);
                    $user->syncRoles($roleNames);
                }

                foreach ($tenantPermissions as $tenantId => $permissionNames) {
                    $contextId = $tenantId === '_global' ? null : $tenantId;
                    setPermissionsTeamId($contextId);
                    $user->syncPermissions($permissionNames);
                }
            } else {
                // Non-tenancy mode
                if (! empty($roles)) {
                    $user->syncRoles($roles);
                }

                if (! empty($permissions)) {
                    $user->syncPermissions($permissions);
                }
            }
        }
    }

    protected static function seedUserTenantPivot(string $pivot): void
    {
        if (blank($pivotData = json_decode($pivot, true))) {
            return;
        }

        $pivotTable = '';
        if (blank($pivotTable)) {
            return;
        }

        foreach ($pivotData as $row) {
            $uniqueKeys = [];

            if (isset($row['user_id'])) {
                $uniqueKeys['user_id'] = $row['user_id'];
            }

            $tenantForeignKey = 'team_id';
            if (! blank($tenantForeignKey) && isset($row[$tenantForeignKey])) {
                $uniqueKeys[$tenantForeignKey] = $row[$tenantForeignKey];
            }

            if (! empty($uniqueKeys)) {
                DB::table($pivotTable)->updateOrInsert($uniqueKeys, $row);
            }
        }
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            return;
        }

        /** @var Model $roleModel */
        $roleModel = Utils::getRoleModel();
        /** @var Model $permissionModel */
        $permissionModel = Utils::getPermissionModel();

        $tenancyEnabled = false;
        $teamForeignKey = 'team_id';

        foreach ($rolePlusPermissions as $rolePlusPermission) {
            $tenantId = $rolePlusPermission[$teamForeignKey] ?? null;

            // Set tenant context for role creation and permission sync
            if ($tenancyEnabled) {
                setPermissionsTeamId($tenantId);
            }

            $roleData = [
                'name' => $rolePlusPermission['name'],
                'guard_name' => $rolePlusPermission['guard_name'],
            ];

            // Include tenant ID in role data (can be null for global roles)
            if ($tenancyEnabled && ! blank($teamForeignKey)) {
                $roleData[$teamForeignKey] = $tenantId;
            }

            $role = $roleModel::firstOrCreate($roleData);

            if (! blank($rolePlusPermission['permissions'])) {
                $permissionModels = collect($rolePlusPermission['permissions'])
                    ->map(fn ($permission) => $permissionModel::firstOrCreate([
                        'name' => $permission,
                        'guard_name' => $rolePlusPermission['guard_name'],
                    ]))
                    ->all();

                $role->syncPermissions($permissionModels);
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (blank($permissions = json_decode($directPermissions, true))) {
            return;
        }

        /** @var Model $permissionModel */
        $permissionModel = Utils::getPermissionModel();

        foreach ($permissions as $permission) {
            if ($permissionModel::whereName($permission['name'])->doesntExist()) {
                $permissionModel::create([
                    'name' => $permission['name'],
                    'guard_name' => $permission['guard_name'],
                ]);
            }
        }
    }
}
