import { Department, RoleLevel } from '@/types/types';

function getRoleName(role: RoleLevel) {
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

type Supervisor = {
    id: number;
    name: string;
};

type EditUser = {
    first_name: string;
    last_name: string;
    email: string;
    started_service_on: string;
    role_id: RoleLevel;
    department_id: number;
    supervisor_id: number;
    annual_leave_days: number;
    phone_number: string;
};

type UserEditModalViewProps = {
    departments: Department[];
    supervisors: Supervisor[];
    user: EditUser;
};

const inputClass =
    'bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl';
const selectClass =
    'bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl';
const headingClass = 'mt-9 mb-4 text-xl font-semibold md:text-2xl';

function UserEditModalView({ departments, supervisors, user }: UserEditModalViewProps) {
    return (
        <div className="my-auto">
            <form className="bg-primary-light text-text-primary border-text-secondary m-auto w-full rounded-3xl border-3 p-8">
                <h1 className="text-3xl font-bold md:text-4xl">Gebruiker bewerken</h1>

                <h2 className={headingClass}>Naam *</h2>
                <div className="flex gap-6">
                    <input name="first_name" type="text" defaultValue={user.first_name} placeholder="Voornaam" className={inputClass} />
                    <input name="last_name" type="text" defaultValue={user.last_name} placeholder="Achternaam" className={inputClass} />
                </div>

                <h2 className={headingClass}>Email *</h2>
                <input type="email" name="email" defaultValue={user.email} placeholder="voorbeeld@email.nl" className={inputClass} />

                <h2 className={headingClass}>Startdatum *</h2>
                <input name="started_service_on" type="date" defaultValue={user.started_service_on} className={selectClass} />

                <h2 className={headingClass}>Rol *</h2>
                <select name="role_id" defaultValue={user.role_id} className={selectClass}>
                    <option value="" disabled>
                        Kies een rol
                    </option>
                    {Object.values(RoleLevel).map((role) => {
                        if (typeof role === 'string') return;
                        return (
                            <option key={role} value={role}>
                                {getRoleName(role)}
                            </option>
                        );
                    })}
                </select>

                <h2 className={headingClass}>Afdeling *</h2>
                <select name="department_id" defaultValue={user.department_id} className={selectClass}>
                    <option value="" disabled>
                        Kies een afdeling
                    </option>
                    {departments.map((department) => (
                        <option key={department.id} value={department.id}>
                            {department.name}
                        </option>
                    ))}
                </select>

                <h2 className={headingClass}>Supervisor *</h2>
                <select name="supervisor_id" defaultValue={user.supervisor_id} className={selectClass}>
                    <option value="" disabled>
                        Kies een supervisor
                    </option>
                    {supervisors.map((supervisor) => (
                        <option key={supervisor.id} value={supervisor.id}>
                            {supervisor.name}
                        </option>
                    ))}
                </select>

                <h2 className={headingClass}>Jaarlijks verloflimiet *</h2>
                <input
                    type="number"
                    name="annual_leave_days"
                    defaultValue={user.annual_leave_days}
                    placeholder="Jaarlijkse hoeveelheid"
                    className={inputClass}
                />

                <h2 className={headingClass}>Telefoonnummer *</h2>
                <input type="tel" name="phone_number" defaultValue={user.phone_number} placeholder="123 - 123 23 21" className={inputClass} />

                <h2 className={headingClass}>BSN</h2>
                <input type="text" name="citizen_service_number" placeholder="123456782" className={inputClass} />

                <div className="flex gap-6">
                    <button
                        type="submit"
                        className="bg-secondary border-text-secondary mt-9 flex w-2/5 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl"
                    >
                        Bewerken
                    </button>
                    <button
                        type="button"
                        className="border-text-secondary bg-accent-bad mt-9 flex w-2/5 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl"
                    >
                        Verwijderen
                    </button>
                </div>
            </form>
        </div>
    );
}

export default {
    title: 'User/UserEditModal',
    component: UserEditModalView,
    tags: ['autodocs'],
};

const departments = [
    { id: 1, name: 'Geodesy' },
    { id: 2, name: 'Marketing' },
    { id: 3, name: 'ICT' },
] as Department[];

const supervisors: Supervisor[] = [
    { id: 1, name: 'Jan de Vries' },
    { id: 2, name: 'Sanne Jansen' },
];

const user: EditUser = {
    first_name: 'Regu',
    last_name: 'Larjoe',
    email: 'Regu.Larjoe@bedrijf.nl',
    started_service_on: '2026-03-01',
    role_id: RoleLevel.Employee,
    department_id: 1,
    supervisor_id: 2,
    annual_leave_days: 25,
    phone_number: '0612345678',
};

export const Formulier = {
    args: { departments, supervisors, user },
};
