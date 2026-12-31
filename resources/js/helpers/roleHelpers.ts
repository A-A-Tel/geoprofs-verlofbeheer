import { SidebarEntryProps } from '@/components/sidebar/SidebarEntry';
import { activities } from '@/routes';
import { create as leaveCreate, index as leaveIndex } from '@/routes/leaves';
import { index as userIndex } from '@/routes/users';
import { systemData } from '@/routes';
import { Role, RoleLevel } from '@/types/propObjects';
import EditIcon from '@mui/icons-material/Edit';
import GroupIcon from '@mui/icons-material/Group';
import ReceiptIcon from '@mui/icons-material/Receipt';
import VisibilityIcon from '@mui/icons-material/Visibility';
import SettingsEthernetIcon from '@mui/icons-material/SettingsEthernet';

type RoleSidebarEntries = SidebarEntryProps & {
    level: RoleLevel | RoleLevel[];
    shouldHaveNotifier?: boolean;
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
        level: [RoleLevel.Manager, RoleLevel.OfficeManager],
        shouldHaveNotifier: true,
    },
    {
        routeDefinition: activities(),
        label: 'Auditlog',
        icon: VisibilityIcon,
        level: RoleLevel.Administrator,
    },
    {
        routeDefinition: systemData(),
        label: 'Systeemgegevens',
        icon: SettingsEthernetIcon,
        level: RoleLevel.Administrator
    }
];

export function getFilteredEntries(role: Role | null | undefined): RoleSidebarEntries[] {
    const roleLevels: RoleLevel[] = [];

    let current = role;
    while (current != null) {
        roleLevels.push(current.id);
        current = current.parent;
    }

    const roleLevelSet = new Set(roleLevels);

    return entries.filter((entry) => (Array.isArray(entry.level) ? entry.level.some((lvl) => roleLevelSet.has(lvl)) : roleLevelSet.has(entry.level)));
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
