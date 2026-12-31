import { Sidebar } from '@/components/sidebar';
import { Department, LeaveType } from '@/types';
import { SystemDataListSplitter } from '@/components/system-data-list-splitter';

type SystemDataProps = {
    departments: Department[]
    leave_types: LeaveType[]
}

export default function index({ departments, leave_types }: SystemDataProps) {
    return (
        <>
            <Sidebar>
                <SystemDataListSplitter departments={departments} leaveTypes={leave_types}/>
            </Sidebar>
        </>
    )
}
