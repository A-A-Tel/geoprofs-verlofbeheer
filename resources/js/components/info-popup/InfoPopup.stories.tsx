import type { Meta, StoryObj } from '@storybook/react-vite';
import { useArgs } from 'storybook/preview-api';
import { fn } from 'storybook/test';
import { InfoPopup } from './InfoPopup';

const meta: Meta<typeof InfoPopup> = {
    title: 'Feedback/InfoPopup',
    component: InfoPopup,
    parameters: {
        layout: 'fullscreen',
    },
    argTypes: {
        title: { control: 'text' },
        content: { control: 'text' },
        isOpen: { control: 'boolean' },
    },
    args: {
        isOpen: true,
        title: 'Gelukt!',
        content: 'Je aanvraag is verstuurd.',
        onClose: fn(),
    },
    render: function Render(args) {
        const [, updateArgs] = useArgs();

        return (
            <InfoPopup
                {...args}
                onClose={() => {
                    args.onClose();
                    updateArgs({ isOpen: false });
                }}
            />
        );
    },
};

export default meta;
type Story = StoryObj<typeof InfoPopup>;

export const Success: Story = {};
export const InvalidDate: Story = {
    args: {
        title: 'Invalide datum',
        content: 'Begindatum kan niet in het verleden zijn.',
    },
};
