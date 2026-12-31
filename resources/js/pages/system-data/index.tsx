import { Sidebar } from '@/components/sidebar';
import { SystemDataListSplitter } from '@/components/system-data-list-splitter';
import { Department, LeaveType } from '@/types';

type SystemDataProps = {
    departments: Department[];
    leave_types: LeaveType[];
};

export default function index({ departments, leave_types }: SystemDataProps) {
    return (
        <>
            <Sidebar>
                <SystemDataListSplitter departments={departments} leaveTypes={leave_types} />
            </Sidebar>
        </>
    );
}
