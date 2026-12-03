(() => {
    'use strict';

    const catalogForm = document.querySelector('#catalog-filter');
    const catalogResults = document.querySelector('#catalog-results');
    if (catalogForm && catalogResults) {
        const query = catalogForm.elements.q;
        const category = catalogForm.elements.category;
        const status = catalogForm.querySelector('.live-search-note');
        let timer;
        let controller;

        const makeElement = (tag, className, text) => {
            const element = document.createElement(tag);
            if (className) element.className = className;
            if (text !== undefined) element.textContent = text;
            return element;
        };

        const renderBooks = (books, csrf) => {
            catalogResults.replaceChildren();
            if (!books.length) {
                catalogResults.append(makeElement('p', 'empty-state', 'Buku tidak ditemukan.'));
                return;
            }

            books.forEach((book) => {
                const card = makeElement('article', 'catalog-card');
                const cover = makeElement('div', 'book-cover');
                cover.append(
                    makeElement('span', '', 'SiPUS'),
                    makeElement('strong', '', String(book.title || '').slice(0, 24)),
                    makeElement('small', '', book.category || '')
                );

                const meta = makeElement('div', 'catalog-meta');
                const available = Number(book.stock_available) > 0;
                meta.append(
                    makeElement('span', `stock-pill ${available ? 'in-stock' : 'out-stock'}`, available ? `Tersedia ${book.stock_available}` : 'Stok habis'),
                    makeElement('h3', '', book.title || ''),
                    makeElement('p', '', `${book.author || ''}${book.publisher ? ` · ${book.publisher}` : ''}`),
                    makeElement('p', '', `Rak ${book.rack_code || '-'}`)
                );

                if (available) {
                    const loanForm = document.createElement('form');
                    loanForm.method = 'post';
                    loanForm.action = 'index.php?action=library';
                    const values = {
                        csrf_token: csrf || catalogForm.dataset.csrfToken || '',
                        task: 'loan_book',
                        section: 'myloans',
                        book_id: book.id
                    };
                    Object.entries(values).forEach(([name, value]) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = name;
                        input.value = value;
                        loanForm.append(input);
                    });
                    const button = makeElement('button', 'button-primary', 'Pinjam buku');
                    loanForm.append(button);
                    meta.append(loanForm);
                }

                card.append(cover, meta);
                catalogResults.append(card);
            });
        };

        const searchCatalog = () => {
            window.clearTimeout(timer);
            timer = window.setTimeout(async () => {
                if (controller) controller.abort();
                controller = new AbortController();
                const params = new URLSearchParams({ q: query.value, category: category.value });
                if (status) status.textContent = 'Memuat hasil pencarian...';
                try {
                    const response = await fetch(`index.php?action=catalog&${params}`, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal
                    });
                    if (!response.ok) throw new Error('Pencarian gagal');
                    const data = await response.json();
                    renderBooks(Array.isArray(data.books) ? data.books : [], data.csrf);
                    if (status) status.textContent = `${data.books.length} buku ditemukan`;
                } catch (error) {
                    if (error.name !== 'AbortError' && status) {
                        status.textContent = 'Pencarian gagal dimuat. Coba lagi sebentar.';
                    }
                }
            }, 250);
        };

        query.addEventListener('input', searchCatalog);
        category.addEventListener('change', searchCatalog);
        catalogForm.addEventListener('submit', (event) => {
            event.preventDefault();
            searchCatalog();
        });
    }

    document.querySelectorAll('form[data-password-match]').forEach((form) => {
        const password = form.querySelector('[data-password]');
        const confirmation = form.querySelector('[data-password-confirmation]');
        if (!password || !confirmation) return;

        const feedback = document.createElement('p');
        feedback.className = 'form-feedback';
        feedback.setAttribute('aria-live', 'polite');
        confirmation.insertAdjacentElement('afterend', feedback);

        const validateMatch = () => {
            const hasConfirmation = confirmation.value.length > 0;
            const matches = password.value === confirmation.value;
            confirmation.setCustomValidity(hasConfirmation && !matches ? 'Konfirmasi kata sandi belum sama.' : '');
            feedback.textContent = !hasConfirmation ? '' : matches ? 'Kata sandi cocok.' : 'Kata sandi belum sama.';
            feedback.classList.toggle('is-valid', hasConfirmation && matches);
            feedback.classList.toggle('is-invalid', hasConfirmation && !matches);
        };
        password.addEventListener('input', validateMatch);
        confirmation.addEventListener('input', validateMatch);
    });

    document.querySelectorAll('.table-wrap table').forEach((table, index) => {
        const wrapper = table.closest('.table-wrap');
        const body = table.tBodies[0];
        if (!wrapper || !body || !body.rows.length) return;

        const searchLabel = document.createElement('label');
        searchLabel.className = 'table-search';
        searchLabel.htmlFor = `table-search-${index}`;
        searchLabel.textContent = 'Cari di tabel';
        const searchInput = document.createElement('input');
        searchInput.type = 'search';
        searchInput.id = `table-search-${index}`;
        searchInput.className = 'table-search-input';
        searchInput.placeholder = 'Ketik kata kunci...';
        searchInput.setAttribute('aria-label', 'Cari data pada tabel ini');
        searchLabel.append(searchInput);
        table.insertAdjacentElement('beforebegin', searchLabel);

        const feedback = document.createElement('p');
        feedback.className = 'table-search-feedback';
        feedback.setAttribute('aria-live', 'polite');
        table.insertAdjacentElement('afterend', feedback);

        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim().toLocaleLowerCase('id');
            let matches = 0;
            Array.from(body.rows).forEach((row) => {
                if (row.hasAttribute('data-search-empty')) return;
                const visible = !term || row.textContent.toLocaleLowerCase('id').includes(term);
                row.hidden = !visible;
                if (visible) matches += 1;
            });
            feedback.textContent = term ? `${matches} baris cocok` : '';
            feedback.hidden = !term;
        });
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const task = form.querySelector('input[name="task"]')?.value;
        const prompt = task === 'loan_book'
            ? 'Ajukan peminjaman buku ini?'
            : task === 'return_book'
                ? 'Konfirmasi buku sudah diterima kembali?'
                : '';
        if (prompt && !window.confirm(prompt)) {
            event.preventDefault();
            return;
        }

        const button = form.querySelector('button[type="submit"], button:not([type])');
        if (!button) return;
        button.disabled = true;
        button.dataset.originalLabel = button.textContent;
        button.textContent = task === 'loan_book' ? 'Mengirim...' : task === 'return_book' ? 'Memproses...' : 'Menyimpan...';
    });

    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });
})();
