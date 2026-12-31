import { Department, LeaveType } from '@/types';

export type SystemDataListSplitterProps = {
    departments: Department[];
    leaveTypes: LeaveType[];
}

export function SystemDataListSplitter({ departments, leaveTypes }: SystemDataListSplitterProps) {
    return <div className='flex flex-col gap-8'>
        <div className='flex flex-col gap-5'>
            <h2 className='text-3xl text-text-primary'>Verloftypes</h2>
            e
        </div>

        <div className='flex flex-col gap-5'>
            <h2 className='text-3xl text-text-primary'>Afdelingen</h2>
            e
        </div>
    </div>
}
