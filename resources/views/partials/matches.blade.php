<!-- Jadwal Pertandingan Section -->
<section class="matches-section">
    <div class="container">
        <!-- Header dengan Countdown -->
        <div class="matches-header">
            <h2 class="matches-title">JADWAL PERTANDINGAN</h2>
            
            <!-- Countdown Timer -->
            <div class="next-match-countdown">
                <span class="countdown-label">PERTANDINGAN SELANJUTNYA</span>
                <div class="countdown-timer" id="matchCountdown" data-match-date="{{ $nextMatch['match_datetime'] }}">
                    <div class="countdown-item">
                        <span class="countdown-value" id="days">00</span>
                        <span class="countdown-label-small">Hari</span>
                    </div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-item">
                        <span class="countdown-value" id="hours">00</span>
                        <span class="countdown-label-small">Jam</span>
                    </div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-item">
                        <span class="countdown-value" id="minutes">00</span>
                        <span class="countdown-label-small">Menit</span>
                    </div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-item">
                        <span class="countdown-value" id="seconds">00</span>
                        <span class="countdown-label-small">Detik</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Match Cards Grid -->
        <div class="matches-grid">
            @foreach($upcomingMatches as $match)
            <div class="match-card">
                <!-- Liga Badge -->
                <div class="league-badge">
                    <img src="{{ asset('images/leagues/' . $match['league_logo']) }}" alt="{{ $match['league'] }}">
                </div>

                <!-- Match Info -->
                <div class="match-info">
                    <div class="match-day">{{ $match['day'] }}, {{ $match['full_date'] }}</div>
                    <div class="match-time">{{ $match['time'] }}</div>
                    <div class="match-stadium">{{ $match['stadium'] }}</div>
                </div>

                <!-- Big Date -->
                <div class="match-date-big">{{ $match['date_display'] }}</div>

                <!-- Teams -->
                <div class="match-teams">
                    <div class="team">
                        <img src="{{ asset('images/teams/' . $match['home_team_logo']) }}" alt="{{ $match['home_team'] }}" class="team-logo">
                        <span class="team-name">{{ $match['home_team'] }}</span>
                    </div>
                    <div class="team">
                        <img src="{{ asset('images/teams/' . $match['away_team_logo']) }}" alt="{{ $match['away_team'] }}" class="team-logo">
                        <span class="team-name">{{ $match['away_team'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>