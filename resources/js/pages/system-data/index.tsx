import { Sidebar } from '@/components/sidebar';
import { Department, LeaveType } from '@/types';

type SystemDataProps = {
    departments: Department[]
    leave_types: LeaveType[]
}

export default function index({ departments, leave_types }: SystemDataProps) {
    return (
        <>
            <Sidebar/>
        </>
    )
}
