import { Department, LeaveType } from '@/types';
import { DepartmentList } from '@/components/department-list';
import { LeaveTypeList } from '@/components/leave-type-list';

export type SystemDataListSplitterProps = {
    departments: Department[];
    leaveTypes: LeaveType[];
}

export function SystemDataListSplitter({ departments, leaveTypes }: SystemDataListSplitterProps) {
    return <div className='flex flex-col gap-8'>
        <div className='flex flex-col gap-5'>
            <h2 className='text-3xl text-text-primary font-bold'>Verloftypes</h2>
            <LeaveTypeList leaveTypes={leaveTypes}/>
        </div>

        <div className='flex flex-col gap-5'>
            <h2 className='text-3xl text-text-primary font-bold'>Afdelingen</h2>
            <DepartmentList departments={departments}/>
        </div>
    </div>
}
