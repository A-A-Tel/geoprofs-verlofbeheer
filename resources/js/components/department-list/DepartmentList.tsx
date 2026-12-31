import { Department } from '@/types';
import { Link } from '@inertiajs/react';
import { create } from '@/routes/users';
import { DepartmentListEntry } from '@/components/department-list/DepartmentListEntry';
import { useState } from 'react';
import { DepartmentFormPopup } from '@/components/department-form-popup/DepartmentFormPopup';

export type DepartmentListProps = {
    departments: Department[];
}

export function DepartmentList({ departments }: DepartmentListProps) {
    const [showPopup, setShowPopup] = useState<boolean>(false);
    const [department, setDepartment] = useState<Department|undefined>();

    const openForm = (department: Department|undefined) => {
        setDepartment(department);
        setShowPopup(true);
    }

    const closePopup = () => {
        setShowPopup(false);
    }

    return (
        <>
            <div className={'flex flex-col'}>
                <button
                    className={'ml-5 bg-secondary text-text-primary w-65 rounded-md p-1'}
                    onClick={() => openForm(undefined)}
                >
                    Nieuwe afdeling aanmaken
                </button>
                <div className="flex flex-wrap items-center gap-3 p-5">
                    {departments.map((department) => (
                        <DepartmentListEntry department={department} openFormCallback={openForm} />
                    ))}
                </div>
            </div>
            {showPopup && <DepartmentFormPopup department={department} closePopup={closePopup} />}
        </>
    )
}
