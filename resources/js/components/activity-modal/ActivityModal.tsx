import type { Activity, User, UserData } from '@/types';
import { type ReactNode, useState } from 'react';
import { JsonPopup } from './JsonPopup';

export type ActivityModalProps = {
    activities: Activity[];
};

type Popup = { title: string; data: unknown } | null;

function formatDate(date: string) {
    const d = new Date(date);
    if (isNaN(d.getTime())) return '-';

    const pad = (n: number) => String(n).padStart(2, '0');

    return `${pad(d.getDate())}-${pad(d.getMonth() + 1)}-${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

function getName(model: User | UserData | null | undefined): string {
    if (!model) return '-';
    if ('data' in model) return `${model.data.first_name} ${model.data.last_name}`;
    if ('first_name' in model) return `${model.first_name} ${model.last_name}`;

    return '-';
}

function shortType(type: string | null | undefined) {
    if (!type) return '-';

    return type.split('\\').pop() ?? type;
}

function parseJson(value: unknown): unknown {
    if (typeof value !== 'string') return value;

    try {
        return JSON.parse(value);
    } catch {
        return value;
    }
}

function isEmpty(value: unknown): boolean {
    const parsed = parseJson(value);

    if (parsed === null || parsed === undefined || parsed === '') return true;
    if (Array.isArray(parsed)) return parsed.length === 0;
    if (typeof parsed === 'object') return Object.keys(parsed).length === 0;

    return false;
}

export function ActivityModal({ activities }: ActivityModalProps) {
    const [popup, setPopup] = useState<Popup>(null);

    const jsonCell = (title: string, value: unknown) =>
        isEmpty(value) ? (
            'leeg'
        ) : (
            <button
                type="button"
                onClick={() => setPopup({ title, data: parseJson(value) })}
                className="bg-background border-text-secondary cursor-pointer rounded-md border-2 px-3 py-1 font-bold"
            >
                Bekijken
            </button>
        );

    const columns: { label: string; render: (activity: Activity) => ReactNode }[] = [
        { label: 'ID', render: (a) => a.id },
        { label: 'Tijdstempel', render: (a) => formatDate(a.created_at) },
        { label: 'Log', render: (a) => a.log_name ?? '-' },
        { label: 'Event', render: (a) => a.event ?? '-' },
        { label: 'Actie', render: (a) => a.description },
        { label: 'Aansprakelijke', render: (a) => getName(a.causer) },
        { label: 'Aansprakelijke type', render: (a) => `${shortType(a.causer_type)} #${a.causer_id ?? '-'}` },
        { label: 'Betrokkene', render: (a) => getName(a.subject) },
        { label: 'Betrokkene type', render: (a) => `${shortType(a.subject_type)} #${a.subject_id ?? '-'}` },
        { label: 'Bijgewerkt', render: (a) => formatDate(a.updated_at) },
        { label: 'Attributen', render: (a) => jsonCell(`Attributen #${a.id}`, a.attribute_changes) },
        { label: 'Eigenschappen', render: (a) => jsonCell(`Eigenschappen #${a.id}`, a.properties) },
    ];

    const gridStyle = { gridTemplateColumns: `repeat(${columns.length}, minmax(8rem, 1fr))` };

    return (
        <>
            {popup && <JsonPopup title={popup.title} data={popup.data} onClose={() => setPopup(null)} />}

            <div className="w-0 min-w-full overflow-x-auto">
                <div className="min-w-max overflow-hidden rounded-t-xl border-2 border-black">
                    <div className="bg-primary-dark text-text-primary grid text-center text-xs font-semibold" style={gridStyle}>
                        {columns.map((column) => (
                            <div key={column.label} className="p-1">
                                {column.label}
                            </div>
                        ))}
                    </div>

                    {activities.map((activity, index) => (
                        <div
                            key={activity.id}
                            className={`text-text-primary grid text-center ${index % 2 === 0 ? 'bg-primary' : 'bg-secondary'}`}
                            style={gridStyle}
                        >
                            {columns.map((column) => (
                                <div key={column.label} className="flex min-h-17 items-center justify-center border border-black p-3">
                                    {column.render(activity)}
                                </div>
                            ))}
                        </div>
                    ))}

                    {activities.length === 0 && <div className="bg-primary text-text-primary p-5 text-center">Geen activiteiten gevonden</div>}
                </div>
            </div>
        </>
    );
}
