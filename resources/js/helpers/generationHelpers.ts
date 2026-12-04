export function generatePassword() {
    const length = 12;
    const numbers = '1234567890';
    const symbols = '!@#$%^&*()_+{}[]|:;<>,.?/~';
    let chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

    chars += numbers;
    chars += symbols;

    let password = '';

    for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * chars.length);
        password += chars[randomIndex];
    }

    return password;
}
