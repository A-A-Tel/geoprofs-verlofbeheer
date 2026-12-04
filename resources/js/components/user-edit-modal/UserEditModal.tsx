import { generatePassword } from '@/helpers/generationHelpers';
import { getRoleName } from '@/helpers/roleHelpers';
import { destroy, update } from '@/routes/users';
import { Department, RoleLevel, StaticDepartments, User } from '@/types/propObjects';
import { FormDataConvertible } from '@inertiajs/core';
import { Form, Link } from '@inertiajs/react';
import { Switch } from '@mui/material';
import { useState } from 'react';

type UserEditModelProps = {
    departments: Department[];
    users: User[];
    user: User;
};

export function UserEditModal({ departments, users, user }: UserEditModelProps) {
    const [role, setRole] = useState(user.role_id);
    const [department, setDepartment] = useState(user.department_id);
    const [, setSupervisor] = useState(user.supervisor_id);
    const [password] = useState(generatePassword());
    const [changePassword, setChangePassword] = useState(false);

    let showSupervisor = false;
    let showDepartmentAndAnnualLeaveDays = true;

    if (role === RoleLevel.Employee) {
        if (department != 0) {
            showSupervisor = true;
        }
    }
    if (role === RoleLevel.Administrator) {
        showDepartmentAndAnnualLeaveDays = false;
    }
    if (role === RoleLevel.OfficeManager) {
        showDepartmentAndAnnualLeaveDays = false;
    }

    departments = departments.filter((department) => department.id !== StaticDepartments.Ict && department.id !== StaticDepartments.Office);

    const stripEmptyFields = (data: Record<string, FormDataConvertible>): Record<string, FormDataConvertible> =>
        Object.fromEntries(Object.entries(data).filter(([, value]) => value !== '' && value !== null && value !== undefined));

    return (
        <div className={`my-auto`}>
            <Form
                className={'bg-primary-light text-text-primary border-text-secondary m-auto w-full rounded-3xl border-3 p-8'}
                action={update(user.id)}
                onSuccess={async () => {
                    await navigator.clipboard.writeText(password);
                }}
                transform={stripEmptyFields}
            >
                <h1 className="text-3xl font-bold md:text-4xl">Gebruiker bewerken</h1>
                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Naam *</h2>
                <div className={'flex gap-6'}>
                    <input
                        name="first_name"
                        required
                        defaultValue={user.data.first_name}
                        type="text"
                        minLength={1}
                        maxLength={32}
                        placeholder={'Voornaam'}
                        className="bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                    />
                    <input
                        name="last_name"
                        required
                        defaultValue={user.data.last_name}
                        type="text"
                        minLength={1}
                        maxLength={32}
                        placeholder={'Achternaam'}
                        className="bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                    />
                </div>
                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Email *</h2>
                <input
                    type="email"
                    defaultValue={user.email}
                    name="email"
                    className="bg-primary-dark border-text-secondary w-full rounded-md border-2 p-2 text-lg md:text-xl"
                    placeholder="voorbeeld@email.nl"
                    required
                />

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Startdatum *</h2>
                <input
                    name="started_service_on"
                    required
                    defaultValue={user.data.started_service_on.substring(0, 10)}
                    type="date"
                    className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                />

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Rol *</h2>
                <select
                    onChange={(e) => {
                        setRole(Number(e.target.value));
                        setSupervisor(0);
                    }}
                    required
                    name="role_id"
                    defaultValue={user.role_id}
                    className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                >
                    <option value="" disabled>
                        Kies een rol
                    </option>
                    {Object.values(RoleLevel).map((role) => {
                        if (typeof role === 'string') return;

                        return (
                            <option className={''} key={role} value={role}>
                                {getRoleName(role)}
                            </option>
                        );
                    })}
                </select>

                {showDepartmentAndAnnualLeaveDays && (
                    <>
                        <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Afdeling</h2>
                        <select
                            required
                            name="department_id"
                            value={department || ''}
                            onChange={(e) => {
                                setDepartment(Number(e.target.value));
                                setSupervisor(0);
                            }}
                            className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                        >
                            <option value="" disabled>
                                Kies een department
                            </option>
                            {departments.map((department) => (
                                <option key={department.id} value={department.id}>
                                    {department.name}
                                </option>
                            ))}
                        </select>
                    </>
                )}

                {showSupervisor && (
                    <>
                        <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Supervisor *</h2>
                        <select
                            required
                            name="supervisor_id"
                            defaultValue={user.department_id}
                            onChange={(e) => setSupervisor(Number(e.target.value))}
                            className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                        >
                            <option value="" disabled>
                                Kies een supervisor
                            </option>
                            {users.map((user) => {
                                if (user.role_id !== RoleLevel.Manager) {
                                    return;
                                }
                                if (user.department_id !== department) {
                                    return;
                                }
                                return (
                                    <option key={user.data.user_id} value={user.data.user_id}>
                                        {user.data.first_name} {user.data.last_name}
                                    </option>
                                );
                            })}
                        </select>
                    </>
                )}

                {showDepartmentAndAnnualLeaveDays ? (
                    <>
                        <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Jaarlijks verloflimiet *</h2>
                        <input
                            type="number"
                            name="annual_leave_days"
                            defaultValue={user.data.annual_leave_days}
                            className="bg-primary-dark border-text-secondary w-full rounded-md border-2 p-2 text-lg md:text-xl"
                            placeholder="Jaarlijkse hoeveelheid"
                            max={255}
                            required
                        />
                    </>
                ) : (
                    <input type="hidden" name="annual_leave_days" value={0} />
                )}

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Telefoonnummer *</h2>
                <input
                    type="tel"
                    defaultValue={user.data.phone_number}
                    name="phone_number"
                    className="bg-primary-dark border-text-secondary w-full rounded-md border-2 p-2 text-lg md:text-xl"
                    placeholder="123 - 123 23 21"
                    minLength={1}
                    maxLength={16}
                    pattern="\+?[0-9]{10,15}"
                    required
                />
                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">BSN</h2>
                <input
                    type="text"
                    name="citizen_service_number"
                    className="bg-primary-dark border-text-secondary w-full rounded-md border-2 p-2 text-lg md:text-xl"
                    placeholder="123456782"
                    pattern="[0-9]{9}"
                    minLength={9}
                    maxLength={9}
                />
                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Reset wachtwoord</h2>
                <Switch checked={changePassword} onChange={(value) => setChangePassword(value.currentTarget.checked)} />
                {changePassword && <input name="password" required type="hidden" value={password} />}

                <div className={'flex gap-6'}>
                    <Link
                        href={destroy(user.id)}
                        className={
                            'border-text-secondary bg-accent-bad mt-9 flex w-2/4 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl'
                        }
                    >
                        Verwijderen
                    </Link>
                    <button
                        type="submit"
                        className={
                            'bg-secondary border-text-secondary mt-9 flex w-2/4 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl'
                        }
                    >
                        Bewerken
                    </button>
                </div>
            </Form>
        </div>
    );
}
