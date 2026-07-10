<footer class="footer" style="padding: 3rem 0; border-top: 1px solid var(--border); background-color: var(--bg-secondary); margin-top: auto; transition: background-color var(--transition-normal), border-color var(--transition-normal);">
    <div class="container" style="display: flex; flex-direction: column; align-items: center; justify-content: space-between; gap: 1.5rem; text-align: center;">
        <p style="font-family: var(--font-mono); font-size: 0.85rem; margin-bottom: 0;">
            &copy; {{ date('Y') }} Hassan Saif. All rights reserved.
        </p>
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; justify-content: center;">
            <a href="mailto:{{ $profile['email'] ?? 'hassan126saif@gmail.com' }}" class="nav-link">// email</a>
            <a href="{{ $profile['linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="nav-link">// linkedin</a>
            <a href="{{ $profile['github'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="nav-link">// github</a>
        </div>
    </div>
</footer>
