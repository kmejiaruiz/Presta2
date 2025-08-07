import { usePage } from '@inertiajs/vue3';

export default function useAuth() {
    const page = usePage();

    interface IAuth {
        permissions: string[];
        roles: string[];
    }

    const user = (page.props?.auth as IAuth) ?? { permissions: [], roles: [] };

    const permissions = user.permissions;
    const roles = user.roles;

    function can(permission: string): boolean {
        return permissions.includes(permission);
    }

    function hasRole(role: string): boolean {
        return roles.includes(role);
    }

    return { can, hasRole };
}
