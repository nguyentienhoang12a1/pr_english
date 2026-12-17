/**
 * Tệp xử lý tương tác giao diện người dùng (UI)
 * Toàn bộ logic nghiệp vụ được bảo mật và xử lý tại backend (PHP)
 */

document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;

    // Khởi tạo và đồng bộ giao diện tối (Dark mode)
    const savedDark = localStorage.getItem('wg-dark');
    const darkToggleBtns = document.querySelectorAll('[data-toggle-dark]');
    
    const updateDarkIcon = (isDark) => {
        darkToggleBtns.forEach(btn => {
            btn.innerHTML = isDark ? '☀️' : '🌙';
        });
    };

    if (savedDark === '1') {
        root.classList.add('dark');
        updateDarkIcon(true);
    } else {
        updateDarkIcon(false);
    }
    
    darkToggleBtns.forEach(b => b.addEventListener('click', () => {
        const isDarkNow = root.classList.toggle('dark');
        localStorage.setItem('wg-dark', isDarkNow ? '1' : '0');
        updateDarkIcon(isDarkNow);
    }));

    // Quản lý trạng thái trình đơn trên thiết bị di động
    const mt = document.querySelector('[data-menu-toggle]');
    const nl = document.querySelector('[data-nav-links]');
    if (mt && nl) mt.addEventListener('click', () => nl.classList.toggle('open'));

    // Chuyển đổi hiển thị giữa biểu mẫu đăng nhập và đăng ký
    document.querySelectorAll('[data-switch-auth]').forEach(b => b.addEventListener('click', e => {
        e.preventDefault();
        const target = b.dataset.switchAuth;
        document.querySelectorAll('.auth-panel').forEach(p => {
            p.classList.remove('active');
            p.style.display = 'none';
        });
        const el = document.querySelector(`[data-auth="${target}"]`);
        if (el) {
            el.classList.add('active');
            el.style.display = 'block';
        }
    }));

    // Giao tiếp với giao diện lập trình ứng dụng (API) dịch thuật
    const form = document.querySelector('[data-translator]');
    if (form) {
        const fromSel = form.querySelector('[name=from]');
        const toSel = form.querySelector('[name=to]');
        const input = form.querySelector('[name=text]');
        const out = form.querySelector('[data-output]');
        const btn = form.querySelector('[data-translate]');
        const swap = form.querySelector('[data-swap]');

        // Đảo ngược ngôn ngữ nguồn và đích
        if (swap) swap.addEventListener('click', () => {
            const f = fromSel.value; 
            fromSel.value = toSel.value; 
            toSel.value = f;
            
            const t = input.value; 
            input.value = out.textContent; 
            out.textContent = t;
        });

        // Gửi yêu cầu dịch thuật văn bản
        form.addEventListener('submit', async e => {
            e.preventDefault();
            if (!input.value.trim()) return;
            
            btn.disabled = true; 
            btn.dataset.label = btn.textContent; 
            btn.textContent = 'Đang dịch...';
            
            try {
                const fd = new FormData();
                fd.append('text', input.value);
                fd.append('from', fromSel.value);
                fd.append('to', toSel.value);
                
                const res = await fetch('php/translate.php', { method: 'POST', body: fd });
                const data = await res.json();
                out.textContent = data.translation || '—';
            } catch { 
                out.textContent = 'Lỗi kết nối máy chủ'; 
            }
            
            btn.disabled = false; 
            btn.textContent = btn.dataset.label;
        });

        // Tích hợp bộ đọc phát âm (Text-to-speech)
        form.querySelectorAll('[data-speak]').forEach(b => b.addEventListener('click', () => {
            const txt = b.dataset.speak === 'in' ? input.value : out.textContent;
            if (txt && 'speechSynthesis' in window) {
                const u = new SpeechSynthesisUtterance(txt);
                u.lang = b.dataset.speak === 'in' ? fromSel.value : toSel.value;
                speechSynthesis.speak(u);
            }
        }));

        // Sao chép nội dung vào khay nhớ tạm
        form.querySelectorAll('[data-copy]').forEach(b => b.addEventListener('click', () => {
            const txt = b.dataset.copy === 'in' ? input.value : out.textContent;
            navigator.clipboard.writeText(txt);
            
            const old = b.textContent; 
            b.textContent = '✓'; 
            setTimeout(() => b.textContent = old, 1200);
        }));
    }

    // Đọc phát âm từ vựng trong danh sách khóa học
    document.querySelectorAll('[data-word-speak]').forEach(b => b.addEventListener('click', () => {
        if ('speechSynthesis' in window) {
            const u = new SpeechSynthesisUtterance(b.dataset.text);
            u.lang = b.dataset.lang || 'en-US';
            speechSynthesis.speak(u);
        }
    }));

    // Xử lý bộ lọc danh sách khóa học theo cấp độ
    const filters = document.querySelectorAll('[data-filter]');
    if (filters.length) {
        filters.forEach(b => b.addEventListener('click', () => {
            filters.forEach(x => x.classList.remove('active'));
            b.classList.add('active');
            const f = b.dataset.filter;
            
            document.querySelectorAll('[data-course]').forEach(c => {
                c.style.display = (f === 'all' || c.dataset.level === f) ? '' : 'none';
            });
        }));
    }
});