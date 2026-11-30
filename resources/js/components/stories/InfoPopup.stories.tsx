import { InfoPopup } from '../info-popup/InfoPopup';

export default {
    title: 'Components/InfoPopup',
    component: InfoPopup,
    tags: ['autodocs'],
    parameters: {
        docs: {
            story: { inline: false, iframeHeight: 400 },
        },
    },
    argTypes: {
        onClose: { action: 'onClose' },
    },
};

export const InfoPopupStory = {
    name: 'Info popup',
    args: {
        title: 'Gelukt',
        content: 'hallo',
        isOpen: true,
    },
};
