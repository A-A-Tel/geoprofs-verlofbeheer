import { LeaveTypeFormPopup } from '@/components/leave-type-form-popup/LeaveTypeFormPopup';
import { LeaveTypeListEntry } from '@/components/leave-type-list/LeaveTypeListEntry';
import { LeaveType } from '@/types';
import { useState } from 'react';

export type LeaveTypeListProps = {
    leaveTypes: LeaveType[];
};

export function LeaveTypeList({ leaveTypes }: LeaveTypeListProps) {
    const [showPopup, setShowPopup] = useState<boolean>(false);
    const [leaveType, setLeaveType] = useState<LeaveType | undefined>();

    const openForm = (leaveType: LeaveType | undefined) => {
        setLeaveType(leaveType);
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
                    {leaveTypes.map((leaveType) => (
                        <LeaveTypeListEntry key={leaveType.id} leaveType={leaveType} openFormCallback={openForm} />
                    ))}
                </div>
            </div>
            {showPopup && <LeaveTypeFormPopup leaveType={leaveType} closePopup={closePopup} />}
        </>
    );
}
