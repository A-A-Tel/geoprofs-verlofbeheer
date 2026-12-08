import { Auth, RoleLevel } from '@/types';

export function authTemplate(role: RoleLevel): Auth {
    const auth: Auth = {
        user: {
            user_id: 1,
            first_name: 'Sto',
            last_name: 'Rybook',
            phone_number: '+310612345678',
            started_service_on: '2026-12-08T00:00:00.000000Z',
            annual_leave_days: 30,
        },
        role: {
            id: RoleLevel.Administrator,
            name: 'Administrator',
        },
        settings: {
            notification_sound: false,
        },
    };

    switch (role) {
        case RoleLevel.Employee:
            auth.role = {
                id: RoleLevel.Employee,
                name: 'Medewerker',
            };
            break;
        case RoleLevel.Manager:
            auth.role = {
                id: RoleLevel.Manager,
                name: 'Manager',
                parent: {
                    id: RoleLevel.Employee,
                    name: 'Medewerker',
                    parent: null,
                },
            };
            break;
        case RoleLevel.DepartmentManager:
            auth.role = {
                id: RoleLevel.DepartmentManager,
                name: 'Afdelingsleider',
                parent: {
                    id: RoleLevel.Manager,
                    name: 'Manager',
                    parent: {
                        id: RoleLevel.Employee,
                        name: 'Medewerker',
                        parent: null,
                    },
                },
            };
            break;
        case RoleLevel.OfficeManager:
            auth.role = {
                id: RoleLevel.OfficeManager,
                name: 'Kantoormanager',
            };
            break;
        case RoleLevel.Administrator:
            break;
    }
    return auth;
}

export function enumControl<T extends Record<string, string | number>>(enumObj: T) {
    const keys = Object.keys(enumObj).filter((key) => isNaN(Number(key)));
    const values = keys.map((key) => enumObj[key]);

    const labels = keys.reduce<Record<string | number, string>>((acc, key) => {
        acc[enumObj[key]] = key;
        return acc;
    }, {});

    return {
        options: values,
        control: {
            type: 'select' as const,
            labels,
        },
    };
}
