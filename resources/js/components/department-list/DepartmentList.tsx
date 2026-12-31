import { DepartmentFormPopup } from '@/components/department-form-popup/DepartmentFormPopup';
import { DepartmentListEntry } from '@/components/department-list/DepartmentListEntry';
import { Department } from '@/types';
import { useState } from 'react';

export type DepartmentListProps = {
    departments: Department[];
};

export function DepartmentList({ departments }: DepartmentListProps) {
    const [showPopup, setShowPopup] = useState<boolean>(false);
    const [department, setDepartment] = useState<Department | undefined>();

    const openForm = (department: Department | undefined) => {
        setDepartment(department);
        setShowPopup(true);
    };

    const closePopup = () => {
        setShowPopup(false);
    };

    return (
        <>
            <div className={'flex flex-col'}>
                <button className={'bg-secondary text-text-primary ml-5 w-65 rounded-md p-1'} onClick={() => openForm(undefined)}>
                    Nieuwe afdeling aanmaken
                </button>
                <div className="flex flex-wrap items-center gap-3 p-5">
                    {departments.map((department) => (
                        <DepartmentListEntry key={department.id} department={department} openFormCallback={openForm} />
                    ))}
                </div>
            </div>
            {showPopup && <DepartmentFormPopup department={department} closePopup={closePopup} />}
        </>
    );
}
