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

type UserCreationModalViewProps = {
    departments: Department[];
    supervisors: Supervisor[];
};

const inputClass =
    'bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl';
const selectClass =
    'bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl';
const headingClass = 'mt-9 mb-4 text-xl font-semibold md:text-2xl';

function UserCreationModalView({ departments, supervisors }: UserCreationModalViewProps) {
    return (
        <div className="my-auto">
            <form className="bg-primary-light text-text-primary border-text-secondary m-auto w-full rounded-3xl border-3 p-8">
                <h1 className="text-3xl font-bold md:text-4xl">Gebruiker aanmaken</h1>

                <h2 className={headingClass}>Naam</h2>
                <div className="flex gap-6">
                    <input name="first_name" type="text" placeholder="Voornaam" className={inputClass} />
                    <input name="last_name" type="text" placeholder="Achternaam" className={inputClass} />
                </div>

                <h2 className={headingClass}>Email</h2>
                <input type="email" name="email" placeholder="voorbeeld@email.nl" className={inputClass} />

                <h2 className={headingClass}>Startdatum</h2>
                <input name="started_service_on" type="date" className={selectClass} />

                <h2 className={headingClass}>Rol</h2>
                <select name="role_id" defaultValue="" className={selectClass}>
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

                <h2 className={headingClass}>Afdeling</h2>
                <select name="department_id" defaultValue="" className={selectClass}>
                    <option value="" disabled>
                        Kies een afdeling
                    </option>
                    {departments.map((department) => (
                        <option key={department.id} value={department.id}>
                            {department.name}
                        </option>
                    ))}
                </select>

                <h2 className={headingClass}>Supervisor</h2>
                <select name="supervisor_id" defaultValue="" className={selectClass}>
                    <option value="" disabled>
                        Kies een supervisor
                    </option>
                    {supervisors.map((supervisor) => (
                        <option key={supervisor.id} value={supervisor.id}>
                            {supervisor.name}
                        </option>
                    ))}
                </select>

                <h2 className={headingClass}>Jaarlijks verloflimiet</h2>
                <input type="number" name="annual_leave_days" placeholder="Jaarlijkse hoeveelheid" className={inputClass} />

                <h2 className={headingClass}>Telefoonnummer</h2>
                <input type="tel" name="phone_number" placeholder="123 - 123 23 21" className={inputClass} />

                <h2 className={headingClass}>BSN</h2>
                <input type="text" name="citizen_service_number" placeholder="123456782" className={inputClass} />

                <button
                    type="submit"
                    className="bg-background border-text-secondary mt-9 flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl"
                >
                    Maken
                </button>
            </form>
        </div>
    );
}

export default {
    title: 'User/UserCreationModal',
    component: UserCreationModalView,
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

export const Formulier = {
    args: { departments, supervisors },
};
