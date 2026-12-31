import { LeaveType } from '@/types';
import EditIcon from '@mui/icons-material/Edit';

export type LeaveTypeListEntryProps = {
    leaveType: LeaveType;
    openFormCallback: (leaveType: LeaveType | undefined) => void;
};

export function LeaveTypeListEntry({ leaveType, openFormCallback }: LeaveTypeListEntryProps) {
    return (
        <button onClick={() => openFormCallback(leaveType)}>
            <div className={'text-text-primary flex font-bold'}>
                <div className={'bg-primary-light border-text-secondary flex items-center gap-5 rounded-lg border-3 p-5'}>
                    <span className={'text-lg'}>{leaveType.name}</span>
                    <EditIcon fontSize="large" />
                </div>
            </div>
        </button>
    );
}
