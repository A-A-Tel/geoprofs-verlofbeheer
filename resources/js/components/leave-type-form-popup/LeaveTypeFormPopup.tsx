import { createPortal } from 'react-dom';
import { Form, Link } from '@inertiajs/react';
import { destroy, store, update } from '@/routes/leaveTypes';
import CloseIcon from '@mui/icons-material/Close';
import { LeaveType, LeaveWindow, RoleLevel } from '@/types';
import { Switch } from '@mui/material';
import { serializeLeaveWindow } from '@/helpers/serializationHelpers';

export type LeaveTypeFormPopupProps = {
    leaveType?: LeaveType
    closePopup: () => void
}

export function LeaveTypeFormPopup({leaveType, closePopup}: LeaveTypeFormPopupProps) {
    return (createPortal((
        <div
            className='fixed top-0 left-0 bg-text-secondary/75 flex w-screen h-screen items-center justify-center'
            onClick={closePopup}
        >
            <Form
                className={'bg-primary-light w-5/6 p-5 rounded-xl text-text-primary'}
                action={leaveType == null ? store() : update(leaveType.id)}
                onClick={e => e.stopPropagation()}
                onSuccess={closePopup}
            >
                <div className="flex w-full flex-row items-center justify-between">
                    <h2 className='text-2xl font-bold'>Verloftype {leaveType == null ? 'aanmaken' : 'bewerken' }</h2>
                    <button type='button' className={'text-3xl md:text-5xl'} onClick={closePopup}>
                        <CloseIcon fontSize="inherit" className="block" />
                    </button>
                </div>

                <div>
                    <h2 className="mt-4 mb-4 text-xl font-semibold md:text-2xl">Typenaam*</h2>
                    <input type="text"
                           name='name'
                           defaultValue={leaveType?.name}
                           maxLength={32}
                           required minLength={1}
                           className="bg-primary-dark border-text-secondary w-full rounded-md border-2 p-2 text-lg md:text-xl"
                    />
                </div>

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Verbruikt verlofdagen*</h2>
                <Switch defaultChecked={leaveType?.uses_leave_days} name='uses_leave_days' />

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Verloftermijn*</h2>
                <select
                    required
                    name="supervisor_id"
                    defaultValue={leaveType ? leaveType.window : ""}
                    className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                >
                    <option value="" disabled>
                        Kies een verloftermijn
                    </option>
                    {Object.values(LeaveWindow).map((window) => {
                        if (typeof window === 'string') {
                            return null;
                        }

                        return (
                            <option key={window} value={window}>
                                {serializeLeaveWindow(window)}
                            </option>
                        );
                    })}
                </select>

                {leaveType == null
                    ? (
                        <button
                            type="submit"
                            className={
                                'bg-background border-text-secondary mt-9 flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl'
                            }
                        >
                            Maken
                        </button>
                    )
                    : (
                        <div className={'flex gap-6'}>
                            <Link
                                href={destroy(leaveType.id)}
                                className={
                                    'border-text-secondary bg-accent-bad mt-9 flex w-2/4 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl'
                                }
                                onSuccess={closePopup}
                            >
                                Verwijderen
                            </Link>
                            <button
                                type="submit"
                                className={
                                    'bg-secondary border-text-secondary mt-9 flex w-2/4 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl'
                                }
                            >
                                Bewerken
                            </button>
                        </div>
                    )
                }
            </Form>
        </div>
    ), document.body));
}
