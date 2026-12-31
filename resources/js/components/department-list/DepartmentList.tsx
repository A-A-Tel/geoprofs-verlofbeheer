import { Department } from '@/types';
import { Link } from '@inertiajs/react';
import { create } from '@/routes/users';
import { DepartmentListEntry } from '@/components/department-list/DepartmentListEntry';

export type DepartmentListProps = {
    departments: Department[];
}

export function DepartmentList({ departments }: DepartmentListProps) {
    return (
        <div className={'flex flex-col'}>
            <button className={'ml-5 bg-secondary text-text-primary w-65 rounded-md p-1'}>Nieuwe afdeling aanmaken</button>
            <div className="flex flex-wrap items-center gap-3 p-5">
                {departments.map((department) => (
                    <DepartmentListEntry department={department} />
                ))}
            </div>
        </div>
    )
}
