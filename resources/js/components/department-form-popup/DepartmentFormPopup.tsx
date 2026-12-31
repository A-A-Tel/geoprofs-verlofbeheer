import { Department } from '@/types';
import { createPortal } from 'react-dom';
import { Form, Link } from '@inertiajs/react';
import { store, update, destroy } from '@/routes/departments'
import CloseIcon from '@mui/icons-material/Close';

export type DepartmentFormPopupProps = {
    department?: Department
    closePopup: () => void
}

export function DepartmentFormPopup({ department, closePopup }: DepartmentFormPopupProps) {
    return (createPortal((
        <div
            className='fixed top-0 left-0 bg-text-secondary/75 flex w-screen h-screen items-center justify-center'
            onClick={closePopup}
        >
            <Form
                className={'bg-primary-light w-5/6 p-5 rounded-xl text-text-primary'}
                action={department == null ? store() : update(department.id)}
                onClick={e => e.stopPropagation()}
                onSuccess={closePopup}
            >
                <div className="flex w-full flex-row items-center justify-between">
                    <h2 className='text-2xl font-bold'>Afdeling {department == null ? 'aanmaken' : 'bewerken' }</h2>
                    <button className={'text-3xl md:text-5xl'} onClick={closePopup} type='button'>
                        <CloseIcon fontSize="inherit" className="block" />
                    </button>
                </div>


                <div>
                    <h2 className="mt-4 mb-4 text-xl font-semibold md:text-2xl">Afdelingsnaam*</h2>
                    <input type="text"
                           name='name'
                           defaultValue={department?.name}
                           maxLength={32}
                           required minLength={1}
                           className="bg-primary-dark border-text-secondary w-full rounded-md border-2 p-2 text-lg md:text-xl"
                    />
                </div>

                {department == null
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
                                href={destroy(department.id)}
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
