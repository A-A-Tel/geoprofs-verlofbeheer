import type { LeaveType } from '@/types';

type LeaveCreateModalViewProps = {
    types: LeaveType[];
    availableDays: number;
};

function LeaveCreateModalView({ types, availableDays }: LeaveCreateModalViewProps) {
    return (
        <div className="my-auto">
            <form
                className="bg-primary-light text-text-primary border-text-secondary m-auto w-full rounded-3xl border-3 p-8"
            >
                <h1 className="text-3xl font-bold md:text-4xl">Stuur een verlofaanvraag</h1>

                <p className="mt-3 text-lg md:text-xl">
                    Je hebt nog {availableDays} verlofdag{availableDays === 1 ? '' : 'en'} over.
                </p>

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Verlofaanvraag type*</h2>
                <select
                    required
                    name="type"
                    className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                >
                    {types.map((type) => (
                        <option key={type.id} value={type.id}>
                            {type.name}
                        </option>
                    ))}
                </select>

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Begindatum*</h2>
                <input
                    name="start_on"
                    required
                    type="date"
                    className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                />

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Einddatum</h2>
                <input
                    name="end_on"
                    type="date"
                    className="bg-primary-dark border-text-secondary flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-lg font-bold md:text-xl"
                />

                <h2 className="mt-9 mb-4 text-xl font-semibold md:text-2xl">Verlofaanvraag reden*</h2>
                <textarea
                    required
                    name="reason"
                    placeholder="..."
                    className="bg-primary-dark border-text-secondary h-30 w-full rounded-md border-2 p-2 text-lg md:text-xl"
                />

                <button
                    type="submit"
                    className="bg-background border-text-secondary mt-9 flex w-full cursor-pointer items-center justify-center rounded-md border-2 p-2 text-xl font-bold md:text-2xl"
                >
                    Versturen
                </button>
            </form>
        </div>
    );
}

export default {
    title: 'Leave/LeaveCreateModal',
    component: LeaveCreateModalView,
    tags: ['autodocs'],
    argTypes: {
        availableDays: { control: { type: 'number', min: 0 } },
    },
};

const types: LeaveType[] = [
    { id: 1, name: 'Vakantie' },
    { id: 2, name: 'Ziekte' },
    { id: 3, name: 'Bijzonder verlof' },
];

export const Formulier = {
    args: { types, availableDays: 12 },
};
