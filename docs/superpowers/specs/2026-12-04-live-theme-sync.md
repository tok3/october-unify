# Live-Theme Git Sync

Der am 3. Dezember 2026 gesicherte Produktionsstand unter `themes/unify` ist die maßgebliche Basis. Alle auf dem Server vorhandenen Theme-Änderungen sollen vollständig und unverändert in einen neuen Git-Branch übernommen werden. Die bereits lokal vorbereitete Entfernung von Google Analytics, Google Tag Manager, Google Ads und browserseitigem Matomo sowie die datensparsame serverseitige Matomo-Messung sollen als separater zweiter Commit folgen.

Der bestehende GitHub-`master` darf nicht auf den Server ausgerollt werden. Der Server bleibt während dieser Arbeiten unverändert. Ein späteres Deployment erfolgt ausschließlich nach ausdrücklicher Freigabe und ausschließlich per Git.
