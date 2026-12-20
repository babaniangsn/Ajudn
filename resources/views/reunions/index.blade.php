@extends('layouts.app')

@section('titre', 'Réunions AJUDN')

@section('contenu')
<div class="page-heading">
    <div>
        <h1><i class="bi bi-calendar2-week-fill me-2" style="color:#176b4b"></i>Réunions AJUDN</h1>
    </div>
    <div class="page-actions">
        <a href="{{ route('reunions.create') }}" class="btn btn-primary"><i class="bi bi-calendar-plus me-1"></i>Programmer une réunion</a>
    </div>
</div>

<div class="meeting-list">
    @forelse ($reunions as $reunion)
        <article class="meeting-card">
            <div class="meeting-date-badge">
                <i class="bi bi-calendar-event" aria-hidden="true"></i>
                <strong>{{ $reunion->date_reunion->format('d') }}</strong>
                <span>{{ $reunion->date_reunion->locale('fr')->translatedFormat('M Y') }}</span>
            </div>
            <div class="meeting-card-content">
                <div class="meeting-card-heading">
                    @php
                        $dateHeureReunion = $reunion->date_reunion->copy()->setTimeFromTimeString($reunion->heure_reunion);
                        $reunionEstTerminee = $dateHeureReunion->isPast();
                    @endphp
                    <div>
                        <div class="meeting-meta"><span><i class="bi bi-clock"></i>{{ substr($reunion->heure_reunion, 0, 5) }}</span>@if ($reunion->lieu)<span><i class="bi bi-geo-alt"></i>{{ $reunion->lieu }}</span>@endif</div>
                        <h2>{{ $reunion->motif }}</h2>
                    </div>
                    <span class="badge {{ $reunionEstTerminee ? 'text-bg-light' : 'text-bg-success' }}">{{ $reunionEstTerminee ? 'Terminée' : 'À venir' }}</span>
                </div>
                <div class="meeting-agenda-wrap">
                    <h3><i class="bi bi-list-check me-1"></i>Points à aborder</h3>
                    <p class="meeting-agenda">{{ $reunion->points_a_parler }}</p>
                </div>
                <div class="meeting-actions">
                    <button type="button" class="btn btn-outline-success" data-export-reunion
                        data-date="{{ ucfirst($reunion->date_reunion->locale('fr')->translatedFormat('l d F Y')) }}"
                        data-date-file="{{ $reunion->date_reunion->format('d-m-Y') }}"
                        data-heure="{{ substr($reunion->heure_reunion, 0, 5) }}"
                        data-motif="{{ $reunion->motif }}"
                        data-points="{{ $reunion->points_a_parler }}"
                        data-lieu="{{ $reunion->lieu ?? '' }}"
                        data-logo="{{ asset('images/ajudn-logo.png') }}">
                        <i class="bi bi-image me-1"></i>Télécharger l’affiche PNG
                    </button>
                    <a href="{{ route('reunions.edit', $reunion) }}" class="btn btn-outline-primary" aria-label="Modifier la réunion {{ $reunion->motif }}"><i class="bi bi-pencil-square me-1"></i>Modifier</a>
                    <form action="{{ route('reunions.destroy', $reunion) }}" method="POST" onsubmit="return confirm('Supprimer cette réunion ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Supprimer</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="card border-0 shadow-sm text-center p-5">
            <i class="bi bi-calendar2-week fs-1 text-success mb-3"></i>
            <h2 class="h5">Aucune réunion programmée</h2>
            <p class="text-muted">Créez une réunion pour définir sa date, son motif et les points à discuter.</p>
            <a href="{{ route('reunions.create') }}" class="btn btn-primary mx-auto"><i class="bi bi-calendar-plus me-1"></i>Programmer une réunion</a>
        </div>
    @endforelse
</div>

@if ($reunions->hasPages())<div class="mt-4">{{ $reunions->links() }}</div>@endif
<div class="visually-hidden" id="reunion-export-status" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
<script>
    (() => {
        const wrapLines = (ctx, text, x, y, maxWidth, lineHeight, maxLines) => {
            const words = String(text || '').trim().split(/\s+/).filter(Boolean);
            const lines = [];
            let line = '';

            for (const word of words) {
                const test = line ? `${line} ${word}` : word;
                if (line && ctx.measureText(test).width > maxWidth) {
                    lines.push(line);
                    line = word;
                } else {
                    line = test;
                }
            }
            if (line) lines.push(line);

            const visibleLines = lines.slice(0, maxLines);
            if (lines.length > maxLines && visibleLines.length) {
                let last = visibleLines[visibleLines.length - 1];
                while (last.length && ctx.measureText(`${last}…`).width > maxWidth) last = last.slice(0, -1);
                visibleLines[visibleLines.length - 1] = `${last.trimEnd()}…`;
            }
            visibleLines.forEach((value, index) => ctx.fillText(value, x, y + index * lineHeight));
            return y + visibleLines.length * lineHeight;
        };

        const roundedRect = (ctx, x, y, width, height, radius) => {
            ctx.beginPath();
            ctx.moveTo(x + radius, y);
            ctx.lineTo(x + width - radius, y);
            ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
            ctx.lineTo(x + width, y + height - radius);
            ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
            ctx.lineTo(x + radius, y + height);
            ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
            ctx.lineTo(x, y + radius);
            ctx.quadraticCurveTo(x, y, x + radius, y);
            ctx.closePath();
        };

        const drawPoster = (button) => {
            const canvas = document.createElement('canvas');
            canvas.width = 1080;
            canvas.height = 1600;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const background = ctx.createLinearGradient(0, 0, 1080, 1350);
            background.addColorStop(0, '#0b2e21');
            background.addColorStop(0.55, '#176b4b');
            background.addColorStop(1, '#104d38');
            ctx.fillStyle = background;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.strokeStyle = 'rgba(255,255,255,.12)';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.arc(1015, 125, 235, 0, Math.PI * 2);
            ctx.stroke();
            ctx.beginPath();
            ctx.arc(1015, 125, 185, 0, Math.PI * 2);
            ctx.stroke();

            roundedRect(ctx, 42, 42, 996, 1516, 30);
            ctx.fillStyle = '#ffffff';
            ctx.fill();
            ctx.save();
            ctx.clip();
            const topAccent = ctx.createLinearGradient(42, 0, 1038, 0);
            topAccent.addColorStop(0, '#cba45d');
            topAccent.addColorStop(0.55, '#176b4b');
            topAccent.addColorStop(1, '#0b2e21');
            ctx.fillStyle = topAccent;
            ctx.fillRect(42, 42, 996, 13);
            ctx.restore();

            const logo = new Image();
            const render = () => {
                ctx.fillStyle = '#eaf3e8';
                ctx.beginPath();
                ctx.arc(540, 203, 135, 0, Math.PI * 2);
                ctx.fill();
                if (logo.complete && logo.naturalWidth) ctx.drawImage(logo, 415, 78, 250, 250);

                ctx.textAlign = 'center';
                ctx.fillStyle = '#333333';
                ctx.font = '600 22px Arial, sans-serif';
                ctx.fillText('ENSEMBLE POUR NIANGHÈNE', 540, 408);

                ctx.fillStyle = '#176b4b';
                ctx.font = '800 23px Arial, sans-serif';
                ctx.fillText('CONVOCATION À UNE RÉUNION', 540, 470);
                ctx.fillStyle = '#18352a';
                ctx.font = '800 56px Arial, sans-serif';
                let titleBottom = wrapLines(ctx, button.dataset.motif, 540, 530, 880, 68, 3);

                ctx.textAlign = 'left';
                const infoY = Math.max(650, titleBottom + 40);
                roundedRect(ctx, 83, infoY, 430, 128, 18);
                ctx.fillStyle = '#eef5ed';
                ctx.fill();
                roundedRect(ctx, 533, infoY, 464, 128, 18);
                ctx.fillStyle = '#f6f1e4';
                ctx.fill();
                ctx.fillStyle = '#333333';
                ctx.font = '700 19px Arial, sans-serif';
                ctx.fillText('DATE', 110, infoY + 27);
                ctx.fillText('HEURE', 560, infoY + 27);
                ctx.fillStyle = '#333333';
                const dateText = button.dataset.date || 'Date à préciser';
                let dateFontSize = 32;
                ctx.font = `800 ${dateFontSize}px Arial, sans-serif`;
                while (ctx.measureText(dateText).width > 382 && dateFontSize > 25) {
                    dateFontSize -= 1;
                    ctx.font = `800 ${dateFontSize}px Arial, sans-serif`;
                }
                ctx.fillText(dateText, 110, infoY + 60);
                ctx.font = '800 32px Arial, sans-serif';
                ctx.fillText(button.dataset.heure || 'Heure à préciser', 560, infoY + 60);
                if (button.dataset.lieu) {
                    ctx.fillStyle = '#333333';
                    ctx.font = '600 20px Arial, sans-serif';
                    wrapLines(ctx, `Lieu : ${button.dataset.lieu}`, 87, infoY + 168, 905, 28, 2);
                }

                const agendaY = infoY + (button.dataset.lieu ? 228 : 204);
                ctx.fillStyle = '#333333';
                ctx.font = '800 26px Arial, sans-serif';
                ctx.fillText(' POINTS À ABORDER:', 83, agendaY);

                const points = String(button.dataset.points || '').split(/\r?\n/).map((point) => point.trim()).filter(Boolean);
                let pointY = agendaY + 62;
                ctx.font = '500 24px Arial, sans-serif';
                ctx.fillStyle = '#333333';
                const maxPoints = Math.min(points.length, 8);
                for (let index = 0; index < maxPoints; index += 1) {
                    pointY = wrapLines(ctx, points[index], 94, pointY, 887, 29, 2) + 10;
                }
                if (points.length > maxPoints) {
                    ctx.fillStyle = '#68776d';
                    ctx.font = '600 16px Arial, sans-serif';
                    ctx.fillText(`Et ${points.length - maxPoints} autre(s) point(s) à l’ordre du jour`, 116, Math.min(pointY, 1370));
                }

                ctx.strokeStyle = '#e3eae1';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(83, 1450);
                ctx.lineTo(997, 1450);
                ctx.stroke();
                ctx.fillStyle = '#68776d';
                ctx.font = '600 18px Arial, sans-serif';
                ctx.fillText('AJUDN · Association des Jeunes Unis pour le Développement de Nianghène', 83, 1480);

                canvas.toBlob((blob) => {
                    if (!blob) return;
                    const link = document.createElement('a');
                    const url = URL.createObjectURL(blob);
                    link.href = url;
                    link.download = `reunion-ajudn-${button.dataset.dateFile || 'date'}.png`;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
                }, 'image/png');
            };

            let rendered = false;
            const renderOnce = () => {
                if (rendered) return;
                rendered = true;
                render();
            };
            logo.onload = renderOnce;
            logo.onerror = renderOnce;
            logo.src = button.dataset.logo || '';
            if (logo.complete) renderOnce();
        };

        document.querySelectorAll('[data-export-reunion]').forEach((button) => {
            button.addEventListener('click', () => drawPoster(button));
        });
    })();
</script>
@endpush
