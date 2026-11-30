import CloseIcon from '@mui/icons-material/Close';

type InfoPopupViewProps = {
    title: string;
    content: string;
};

function InfoPopupView({ title, content }: InfoPopupViewProps) {
    return (
        <div className="bg-text-secondary/75 fixed inset-0 flex h-screen w-screen items-center justify-center">
            <div className="text-text-primary bg-primary-light flex w-2/3 flex-col gap-3 rounded-xl p-5 md:w-1/3">
                <div className="flex w-full flex-row items-center justify-between">
                    <h2 className="text-2xl font-bold md:text-4xl">{title}</h2>
                    <button className="text-3xl md:text-5xl">
                        <CloseIcon fontSize="inherit" className="block" />
                    </button>
                </div>
                <p className="text-lg md:text-2xl">{content}</p>
            </div>
        </div>
    );
}

export default {
    title: 'Popup/InfoPopup',
    component: InfoPopupView,
    tags: ['autodocs'],
    argTypes: {
        title: { control: 'text' },
        content: { control: 'text' },
    },
};

export const Popup = {
    args: {
        title: 'Gelukt',
        content: 'Wow',
    },
};
