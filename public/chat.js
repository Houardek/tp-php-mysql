async function actualiser() {
    try {
        const response = await fetch('chat.php?fil=1', { cache: 'no-store' });
        if (response.ok) {
            const messages = await response.json();
            const items = messages.map(({ heure, pseudo, corps }) => {
                const item = document.createElement('li');
                const auteur = document.createElement('strong');
                auteur.textContent = pseudo;
                item.append(heure + ' · ', auteur, ' — ' + corps);
                return item;
            });
            document.querySelector('#messages').replaceChildren(...items);
        }
    } catch {
    } finally {
        setTimeout(actualiser, 3000);
    }
}
setTimeout(actualiser, 3000);

