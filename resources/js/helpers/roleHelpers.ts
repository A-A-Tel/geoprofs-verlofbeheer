import { SidebarEntryProps } from '@/components/sidebar/SidebarEntry';
import { index as activityIndex } from '@/routes/activities';
import { create as leaveCreate, index as leaveIndex } from '@/routes/leaves';
import { index as userIndex } from '@/routes/users';
import { Role, RoleLevel } from '@/types/propObjects';
import EditIcon from '@mui/icons-material/Edit';
import GroupIcon from '@mui/icons-material/Group';
import ReceiptIcon from '@mui/icons-material/Receipt';
import VisibilityIcon from '@mui/icons-material/Visibility';

type RoleSidebarEntries = SidebarEntryProps & {
    level: RoleLevel;
};

const entries: RoleSidebarEntries[] = [
    {
        routeDefinition: leaveCreate(),
        label: 'Verlofaanvraag aanmaken',
        icon: EditIcon,
        level: RoleLevel.Employee,
    },
    {
        routeDefinition: userIndex(),
        label: 'Gebruikers inzien',
        icon: GroupIcon,
        level: RoleLevel.OfficeManager,
    },
    {
        routeDefinition: leaveIndex(),
        label: 'Verlofoverzicht',
        icon: ReceiptIcon,
        level: RoleLevel.Manager,
    },
    {
        routeDefinition: activityIndex(),
        label: 'Auditlog',
        icon: VisibilityIcon,
        level: RoleLevel.Administrator,
    },
];

export function getFilteredEntries(role: Role | null | undefined): SidebarEntryProps[] {
    const roleLevels: RoleLevel[] = [];

    while (role != null) {
        roleLevels.push(role.id);
        role = role.parent;
    }

    return entries.filter((entry) => roleLevels.includes(entry.level));
}

export function getRoleName(role: RoleLevel) {
    switch (role) {
        case RoleLevel.Employee:
            return 'Medewerker';
        case RoleLevel.OfficeManager:
            return 'Kantoormanager';
        case RoleLevel.Administrator:
            return 'Administrator';
        case RoleLevel.DepartmentManager:
            return 'Afdelingsleider';
        case RoleLevel.Manager:
            return 'Manager';
    }
}
