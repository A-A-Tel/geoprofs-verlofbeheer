import { InertiaMockProvider, type InertiaMock } from './mocks/inertia';
import type { Preview } from '@storybook/react-vite';
// @ts-ignore
import '../resources/css/app.css'

declare module '@storybook/react-vite' {
    interface Parameters {
        inertia?: InertiaMock;
    }
}

const preview: Preview = {
    decorators: [
        (Story, { parameters }) => (
            <InertiaMockProvider value={parameters.inertia}>
                <Story />
            </InertiaMockProvider>
        ),
    ],
};

export default preview;
