import CloseIcon from '@mui/icons-material/Close';
import type { ReactNode } from 'react';
import { createPortal } from 'react-dom';

export type JsonPopupProps = {
    title: string;
    data: unknown;
    onClose: () => void;
};

const tokenPattern = /("(?:\\.|[^"\\])*")(\s*:)?|\b(true|false|null)\b|(-?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)|([{}[\]:,])/g;

function highlightLine(line: string): ReactNode[] {
    const parts: ReactNode[] = [];
    let last = 0;

    for (const match of line.matchAll(tokenPattern)) {
        const index = match.index ?? 0;
        if (index > last) parts.push(line.slice(last, index));

        const [full, string, colon, keyword, number, punctuation] = match;

        if (string && colon) {
            parts.push(
                <span key={index} className="text-purple-400">
                    {string}
                </span>,
                <span key={`${index}-colon`} className="text-divider">
                    {colon}
                </span>,
            );
        } else if (string) {
            parts.push(
                <span key={index} className="text-accent">
                    {string}
                </span>,
            );
        } else if (keyword) {
            parts.push(
                <span key={index} className="text-action-neutral">
                    {keyword}
                </span>,
            );
        } else if (number) {
            parts.push(
                <span key={index} className="text-accent">
                    {number}
                </span>,
            );
        } else if (punctuation) {
            parts.push(
                <span key={index} className="text-divider">
                    {punctuation}
                </span>,
            );
        } else {
            parts.push(full);
        }

        last = index + full.length;
    }

    if (last < line.length) parts.push(line.slice(last));

    return parts;
}

export function JsonPopup({ title, data, onClose }: JsonPopupProps) {
    const lines = JSON.stringify(data, null, 2)
        .split('\n')
        .map((text, position) => ({ number: position + 1, text }));

    return createPortal(
        <div className="bg-text-secondary/75 fixed inset-0 flex h-screen w-screen items-center justify-center" onClick={onClose}>
            <div
                onClick={(e) => e.stopPropagation()}
                className="text-text-primary bg-primary-light flex w-2/3 flex-col gap-3 rounded-xl p-5 md:w-1/2"
            >
                <div className="flex w-full flex-row items-center justify-between">
                    <h2 className="text-2xl font-bold md:text-3xl">{title}</h2>
                    <button className="text-3xl md:text-4xl" onClick={onClose}>
                        <CloseIcon fontSize="inherit" className="block" />
                    </button>
                </div>
                <pre className="bg-primary-dark max-h-[60vh] overflow-auto rounded-md p-3 font-mono text-sm whitespace-pre">
                    {lines.map((line) => (
                        <div key={line.number}>{highlightLine(line.text)}</div>
                    ))}
                </pre>
            </div>
        </div>,
        document.body,
    );
}
