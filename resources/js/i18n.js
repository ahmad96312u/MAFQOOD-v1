const source = document.getElementById('interface-translations');
const messages = source ? JSON.parse(source.textContent) : {};

export function translate(key, replacements = {}) {
    let value = messages[key] ?? key;

    for (const [name, replacement] of Object.entries(replacements)) {
        value = value.replaceAll(`:${name}`, String(replacement));
    }

    return value;
}
