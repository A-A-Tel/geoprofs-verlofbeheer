import type { Activity, User } from '@/types';

export type ActivityModalProps = {
    activities: Activity[];
};

const columns = ['Tijdstempel', 'Actie', 'Aansprakelijke', 'Betrokkene'];

function formatDate(date: string) {
    const d = new Date(date);
    if (isNaN(d.getTime())) return '-';

    const pad = (n: number) => String(n).padStart(2, '0');

    return `${pad(d.getDate())}-${pad(d.getMonth() + 1)}-${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function getName(model: User | null | undefined) {
    if (!model?.data) return '-';

    return `${model.data.first_name} ${model.data.last_name}`;
}

export function ActivityModal({ activities }: ActivityModalProps) {
    return (
        <div className="m-auto w-full overflow-hidden rounded-t-xl border-2 border-black md:w-3/4">
            <div className="bg-primary-dark text-text-primary grid grid-cols-4 text-center text-xs font-semibold">
                {columns.map((column) => (
                    <div key={column} className="p-1">
                        {column}
                    </div>
                ))}
            </div>

            {activities.map((activity, index) => (
                <div
                    key={activity.id}
                    className={`text-text-primary grid grid-cols-4 text-center text-lg ${index % 2 === 0 ? 'bg-primary' : 'bg-secondary'}`}
                >
                    <div className="flex min-h-17 items-center justify-center border border-black p-3">{formatDate(activity.created_at)}</div>
                    <div className="flex min-h-17 items-center justify-center border border-black p-3">{activity.description}</div>
                    <div className="flex min-h-17 items-center justify-center border border-black p-3">{getName(activity.causer)}</div>
                    <div className="flex min-h-17 items-center justify-center border border-black p-3">{getName(activity.subject)}</div>
                </div>
            ))}

            {activities.length === 0 && <div className="bg-primary text-text-primary p-5 text-center">Geen activiteiten gevonden</div>}
        </div>
    );
}
