-- In phpMyAdmin seleziona il database del progetto Employee e poi Importa.
-- La tabella esistente deve avere id auto-increment, name, address e salary.
-- I nomi e gli indirizzi sono fittizi. A parità di indirizzo demo la riga viene saltata.
-- Puoi ripetere l'importazione mantenendo le righe già presenti.
INSERT INTO employees (name, address, salary, badge, foto, foto_mime)
SELECT demo.nome, demo.indirizzo, demo.stipendio, CONCAT('DM-OP-', LPAD(demo.n, 4, '0')),
    CASE WHEN demo.n=1 THEN UNHEX('89504e470d0a1a0a0000000d4948445200000048000000480802000000da8f2410000002a449444154789ced9a4d4f13511486efb51f1068498329d2508212b02158d3866a299450aa0311626c5dbae00f18137f816cfc0398b0d5856e882e4c8c2946105b0543a11a9498f8b171635402ba6afa91382e9adc4ec7763a33775a73cc7956734eeedbcc33f7747a17a5fd912be47fe4c8bfbe81468162d0403168a01834500c1a28060d1483068a4103c5a08162d0403168a01834500c1a66fe8f58be7523e0f5483b8fd636afdf5c6a4ebc16bc3bd6eb728e9c3a296b0ae1407b5b6b13e20af08ac584094aa9acd9da62bd30196c425c017eb1f1aafdb8106e425c012e31fff0e07177372b7f8b22bb0efa865c5d471b1a57864b4cf65c6fdf4fb06b4a69addd302aae8c7e318bd93c171d65e5b7fdc3c53b0fb2b93cebc414c789335e17fd6253219fc36e63e54a2a9dcde5935bbbac33d0d7e3f5f437285e17fd627161425a269269424822b955b166bae653e78cd745a798c36e9b0af958f9fde06766ef232164fdd59b5cbec0fa17a32193c964785c0d3ac5e6a2a31673f9d4f224b52d8a2221249bcbbfd87ecbfa9d8e8ec9b3a70d8fab41a798ec8596785e1ea1d2503162d5c68933ae063d627d3dc7fcc383acdc3ffcb5f3ee032bd7365f178a45569e1f1bb1b7b7191857899e43b0ec3bedec747c7a76afd6e216ab6536125c7ebc6e545c257a764ceb2f8c6c9c38e32ad12c16f07a7a5d5d9a2267bc1e77b7d390b87a348fa26c90ae2e2caea4d27f2f9bbf3cb3706dbe744d29bd248c2fdd7dc81f578fb61db35a2cb391f239285f28a6d2bb5557aebedc9196251fceb826b4899d1bf377d8caefa88dcc9ef47427e5eb8f83f79fbfb0f284dbe51b1ae08c6bba556d62b1e98a73d0d3cae72a637523232de33361ceb8dabb24841042f1df6fc0403168a01834500c1a28060d1483068a4103c5a08162d0403168a01834500c1a28068d3fb8180c563956b33d0000000049454e44ae426082') ELSE NULL END,
    CASE WHEN demo.n=1 THEN 'image/png' ELSE NULL END
FROM (
    SELECT n,
        CONCAT(
            ELT(1 + MOD(n - 1, 10), 'Ada', 'Bruno', 'Carla', 'Dario', 'Elena',
                'Fabio', 'Gina', 'Luca', 'Marta', 'Nora'),
            ' ',
            ELT(1 + MOD(FLOOR((n - 1) / 10), 10), 'Alba', 'Bruni', 'Costa',
                'Doria', 'Ferri', 'Gatti', 'Lodi', 'Mori', 'Riva', 'Serra')
        ) AS nome,
        CONCAT('Via Esempio ', LPAD(n, 4, '0'), ' (demo Employee)') AS indirizzo,
        1800 + MOD(n * 37, 2201) AS stipendio
    FROM (
        SELECT 1 + centinaia.d * 100 + decine.d * 10 + unita.d AS n
        FROM (SELECT 0 AS d UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3
              UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
              UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS centinaia
        CROSS JOIN (SELECT 0 AS d UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3
              UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
              UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS decine
        CROSS JOIN (SELECT 0 AS d UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3
              UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
              UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS unita
    ) AS numeri
) AS demo
LEFT JOIN employees AS presenti ON presenti.address = demo.indirizzo
LEFT JOIN employees AS assegnati ON assegnati.badge = CONCAT('DM-OP-', LPAD(demo.n, 4, '0'))
WHERE presenti.id IS NULL AND assegnati.id IS NULL;

SELECT COUNT(*) AS dipendenti_demo
FROM employees
WHERE address LIKE 'Via Esempio ____ (demo Employee)';
