import { useTypedPage } from '@/hooks/typedPage';
import { approve, deny, forward, index } from '@/routes/leaves';
import { Leave, RoleLevel } from '@/types/propObjects';
import { Form, Link } from '@inertiajs/react';

export type LeaveRequestOverviewProps = {
    leave: Leave;
};

function laravelDateToInput(laravelDate: string) {
    if (!laravelDate) return '';

    const normalizedString = laravelDate.includes(' ') && !laravelDate.includes('T') ? laravelDate.replace(' ', 'T') : laravelDate;

    const date = new Date(normalizedString);

    if (isNaN(date.getTime())) return '';

    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

export function LeaveReviewModal({ leave }: LeaveRequestOverviewProps) {
    const { props } = useTypedPage();

    let positiveRoute = forward;
    let positiveColor = 'bg-secondary';
    let positiveTitle = 'Doorzetten';
    if (props.auth?.role.id === RoleLevel.DepartmentManager || props.auth?.role.id === RoleLevel.OfficeManager) {
        positiveRoute = approve;
        positiveColor = 'bg-action-good';
        positiveTitle = 'Goedkeuren';
    }

    return (
        <Form
            className={'bg-primary-light text-text-primary border-text-secondary m-auto grid gap-12 rounded-3xl border-3 p-8 md:w-1/2'}
            method="POST"
            action={'#'}
        >
            <div className={'flex flex-col gap-8'}>
                <Link href={index()}>
                    <button
                        type={'submit'}
                        className={'bg-secondary border-text-secondary flex cursor-pointer items-center justify-center rounded-md p-2'}
                    >
                        ← Terug
                    </button>
                </Link>
                <div className={'flex flex-col gap-2'}>
                    <h2 className="mt-2 mb-4 text-xl font-semibold md:text-2xl">Aanvragende</h2>
                    <input
                        name="name"
                        disabled={true}
                        placeholder={leave.requester.data.first_name + ' ' + leave.requester.data.last_name}
                        type={'text'}
                        className={
                            'bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl'
                        }
                    />
                </div>
                <div className={'flex flex-col gap-2'}>
                    <h2 className="mt-2 mb-4 text-xl font-semibold md:text-2xl">Verloftype</h2>
                    <input
                        name="type"
                        disabled={true}
                        placeholder={leave.type.name}
                        type={'text'}
                        className={
                            'bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl'
                        }
                    />
                </div>
                <div className={'flex gap-6'}>
                    <input
                        name="start"
                        required
                        disabled={true}
                        placeholder={laravelDateToInput(leave.start_on)}
                        type="text"
                        className="bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                    />
                    <input
                        name="end"
                        required
                        disabled={true}
                        placeholder={leave.end_on !== null ? laravelDateToInput(leave.end_on) : 'Geen einddatum / Enkele dag'}
                        type="text"
                        maxLength={32}
                        className="bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                    />
                </div>
                <div className={'flex flex-col gap-2'}>
                    <h2 className="mt-2 mb-4 text-xl font-semibold md:text-2xl">Verlofreden</h2>
                    <textarea
                        name="reason"
                        disabled={true}
                        placeholder={leave.reason}
                        className={
                            'bg-primary-dark border-text-secondary flex w-full items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl'
                        }
                    />
                </div>
                <div className={'flex gap-5'}>
                    <Link
                        method={'patch'}
                        href={deny(leave.id)}
                        className={
                            'border-text-secondary bg-accent-bad mt-9 flex w-2/4 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl'
                        }
                    >
                        Afkeuren
                    </Link>
                    <Link
                        method={'patch'}
                        href={positiveRoute(leave.id)}
                        className={`border-text-secondary mt-9 flex w-2/4 cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl ${positiveColor} `}
                    >
                        {positiveTitle}
                    </Link>
                </div>
            </div>
        </Form>
    );
}
