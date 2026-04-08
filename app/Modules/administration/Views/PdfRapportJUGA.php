<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableaux Comptables - Société Coopérative JUGA</title>
    <style>
        @media print {
            .no-print { display: none; }
            @page { margin: 2cm; }
        }
        
        body {
            font-family: 'Times New Roman', serif;
            max-width: 21cm;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .page {
            background: white;
            padding: 2cm;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            min-height: 27cm;
            position: relative;
        }
        
        .header {
            border: 3px double #000;
            padding: 15px;
            margin-bottom: 30px;
            background: linear-gradient(to bottom, #f9f9f9, #ffffff);
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        
        .header-left {
            flex: 1;
        }
        
        .header-center {
            flex: 2;
            text-align: center;
        }
        
        .header-right {
            flex: 1;
            text-align: right;
        }
        
        .logo-placeholder {
            width: 80px;
            height: 80px;
            border: 2px solid #333;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #666;
        }
        
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
            color: #1a1a1a;
        }
        
        .header h2 {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
            color: #2563eb;
        }
        
        .header-info {
            display: flex;
            justify-content: space-around;
            margin-top: 10px;
            font-size: 10px;
            color: #555;
        }
        
        .header-info div {
            text-align: center;
        }
        
        .titre-tableau {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
            padding: 10px;
            background: #2563eb;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .document-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 11px;
            padding: 8px;
            background: #f0f0f0;
            border-left: 4px solid #2563eb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table, th, td {
            border: 1px solid #000;
        }
        
        th {
            background-color: #2563eb;
            color: white;
            padding: 12px 8px;
            font-weight: bold;
            text-align: left;
            font-size: 11px;
        }
        
        td {
            padding: 10px 8px;
            font-size: 11px;
            height: 30px;
        }
        
        .total-row {
            background-color: #fef3c7;
            font-weight: bold;
            border-top: 3px double #000;
        }
        
        .signature-section {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            border: 1px solid #ccc;
            padding: 15px;
            background: #f9f9f9;
        }
        
        .signature-box p {
            margin: 5px 0;
            font-size: 11px;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            margin-top: 40px;
            width: 100%;
        }
        
        .footer {
            position: absolute;
            bottom: 1.5cm;
            left: 2cm;
            right: 2cm;
            border-top: 2px solid #dc2626;
            padding-top: 10px;
        }
        
        .alert-box {
            background: #fee2e2;
            border: 2px solid #dc2626;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        
        .alert-box h3 {
            margin: 0 0 8px 0;
            color: #991b1b;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            display: flex;
            align-items: center;
        }
        
        .alert-icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            background: #dc2626;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 20px;
            font-weight: bold;
            margin-right: 8px;
        }
        
        .alert-box p {
            margin: 5px 0;
            font-size: 10px;
            color: #7f1d1d;
            font-weight: bold;
        }
        
        .footer-info {
            font-size: 9px;
            text-align: center;
            color: #666;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #ccc;
        }
        
        .button-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .download-btn, .print-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            margin: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .download-btn:hover, .print-btn:hover {
            background: #1d4ed8;
        }
        
        .print-btn {
            background: #16a34a;
        }
        
        .print-btn:hover {
            background: #15803d;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        .reference-number {
            font-size: 10px;
            color: #666;
            text-align: right;
            margin-top: -10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="button-container no-print">
        <button class="print-btn" onclick="window.print()">🖨️ Imprimer</button>
        <button class="download-btn" onclick="telechargerWord()">📄 Télécharger Word</button>
    </div>

    <!-- PAGE 1: Fiche de Dépenses -->
    <div class="page">
        <div class="header">
            <div class="header-top">
                <div class="header-left">
                    <div class="logo-placeholder">LOGO</div>
                </div>
                <div class="header-center">
                    <h1>République du Burundi</h1>
                    <h2>Société Coopérative JUGA</h2>
                    <p style="font-size: 11px; margin: 5px 0; font-style: italic;">Unité - Travail - Progrès</p>
                </div>
                <div class="header-right">
                    <div class="logo-placeholder">SCEAU</div>
                </div>
            </div>
            <div class="header-info">
                <div>
                    <strong>Adresse:</strong><br>
                    _________________
                </div>
                <div>
                    <strong>Téléphone:</strong><br>
                    _________________
                </div>
                <div>
                    <strong>Email:</strong><br>
                    _________________
                </div>
            </div>
        </div>
        
        <div class="titre-tableau">Fiche de Dépenses</div>
        
        <div class="document-info">
            <div><strong>Période:</strong> Du __________ au __________</div>
            <div><strong>N° Document:</strong> DEP-______</div>
            <div><strong>Date d'émission:</strong> __________</div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 12%;">Date</th>
                    <th style="width: 10%;">Jours</th>
                    <th style="width: 18%;">Montant Reçu (BIF)</th>
                    <th style="width: 18%;">Montant Dépense (BIF)</th>
                    <th style="width: 18%;">Montant Restant (BIF)</th>
                    <th style="width: 24%;">Fait par</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;"><strong>TOTAL DÉPENSES:</strong></td>
                    <td><strong></strong></td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
        
        <div class="signature-section">
            <div class="signature-box">
                <p><strong>Préparé par:</strong></p>
                <p>Nom: _____________________</p>
                <p>Fonction: _________________</p>
                <div class="signature-line"></div>
                <p style="text-align: center;">Signature et Date</p>
            </div>
            <div class="signature-box">
                <p><strong>Approuvé par:</strong></p>
                <p>Nom: _____________________</p>
                <p>Fonction: _________________</p>
                <div class="signature-line"></div>
                <p style="text-align: center;">Signature et Date</p>
            </div>
        </div>
        
        <div class="footer">
            <div class="alert-box">
                <h3><span class="alert-icon">⚠</span>AVERTISSEMENT IMPORTANT - FRAUDE ET VOL</h3>
                <p>• Toute dépense non enregistrée dans ce document sera considérée comme un VOL et fera l'objet de poursuites judiciaires.</p>
                <p>• Tout montant reçu non déclaré constitue un DÉTOURNEMENT DE FONDS passible de sanctions légales.</p>
                <p>• Les fausses signatures ou falsifications de documents sont des CRIMES punis par la loi burundaise.</p>
                <p>• Ce document doit être conservé pendant 10 ans minimum pour contrôle et audit.</p>
            </div>
            <div class="footer-info">
                Document officiel de la Société Coopérative JUGA | Confidentiel | Toute reproduction non autorisée est interdite
            </div>
        </div>
    </div>

    <!-- PAGE 2: Fichier Journalier des Recettes -->
    <div class="page page-break">
        <div class="header">
            <div class="header-top">
                <div class="header-left">
                    <div class="logo-placeholder">LOGO</div>
                </div>
                <div class="header-center">
                    <h1>République du Burundi</h1>
                    <h2>Société Coopérative JUGA</h2>
                    <p style="font-size: 11px; margin: 5px 0; font-style: italic;">Unité - Travail - Progrès</p>
                </div>
                <div class="header-right">
                    <div class="logo-placeholder">SCEAU</div>
                </div>
            </div>
            <div class="header-info">
                <div>
                    <strong>Adresse:</strong><br>
                    _________________
                </div>
                <div>
                    <strong>Téléphone:</strong><br>
                    _________________
                </div>
                <div>
                    <strong>Email:</strong><br>
                    _________________
                </div>
            </div>
        </div>
        
        <div class="titre-tableau">Fichier Journalier des Recettes</div>
        
        <div class="document-info">
            <div><strong>Période:</strong> Du __________ au __________</div>
            <div><strong>N° Document:</strong> REC-______</div>
            <div><strong>Date d'émission:</strong> __________</div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 12%;">Date</th>
                    <th style="width: 10%;">Jours</th>
                    <th style="width: 12%;">Qté (kg)</th>
                    <th style="width: 20%;">Montant Total (BIF)</th>
                    <th style="width: 30%;">Nom / Description</th>
                    <th style="width: 16%;">Signature</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td></tr>
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;"><strong>TOTAL RECETTES:</strong></td>
                    <td><strong></strong></td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
        
        <div class="signature-section">
            <div class="signature-box">
                <p><strong>Enregistré par:</strong></p>
                <p>Nom: _____________________</p>
                <p>Fonction: _________________</p>
                <div class="signature-line"></div>
                <p style="text-align: center;">Signature et Date</p>
            </div>
            <div class="signature-box">
                <p><strong>Vérifié par:</strong></p>
                <p>Nom: _____________________</p>
                <p>Fonction: _________________</p>
                <div class="signature-line"></div>
                <p style="text-align: center;">Signature et Date</p>
            </div>
        </div>
        
        <div class="footer">
            <div class="alert-box">
                <h3><span class="alert-icon">⚠</span>AVERTISSEMENT IMPORTANT - FRAUDE ET VOL</h3>
                <p>• Toute recette non enregistrée dans ce document sera considérée comme un VOL et fera l'objet de poursuites judiciaires.</p>
                <p>• La dissimulation de recettes constitue un DÉTOURNEMENT DE FONDS passible de sanctions pénales.</p>
                <p>• Toute manipulation ou falsification des quantités ou montants est un DÉLIT grave.</p>
                <p>• Les contrôles croisés sont effectués régulièrement. Toute irrégularité sera signalée aux autorités compétentes.</p>
            </div>
            <div class="footer-info">
                Document officiel de la Société Coopérative JUGA | Confidentiel | Toute reproduction non autorisée est interdite
            </div>
        </div>
    </div>

    <!-- PAGE 3: Fichier des Versements -->
    <div class="page">
        <div class="header">
            <div class="header-top">
                <div class="header-left">
                    <div class="logo-placeholder">LOGO</div>
                </div>
                <div class="header-center">
                    <h1>République du Burundi</h1>
                    <h2>Société Coopérative JUGA</h2>
                    <p style="font-size: 11px; margin: 5px 0; font-style: italic;">Unité - Travail - Progrès</p>
                </div>
                <div class="header-right">
                    <div class="logo-placeholder">SCEAU</div>
                </div>
            </div>
            <div class="header-info">
                <div>
                    <strong>Adresse:</strong><br>
                    _________________
                </div>
                <div>
                    <strong>Téléphone:</strong><br>
                    _________________
                </div>
                <div>
                    <strong>Email:</strong><br>
                    _________________
                </div>
            </div>
        </div>
        
        <div class="titre-tableau">Fichier des Versements</div>
        
        <div class="document-info">
            <div><strong>Période:</strong> Du __________ au __________</div>
            <div><strong>N° Document:</strong> VER-______</div>
            <div><strong>Date d'émission:</strong> __________</div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Date de Versement</th>
                    <th style="width: 20%;">Montant Versé (BIF)</th>
                    <th style="width: 12%;">Jours</th>
                    <th style="width: 30%;">Versé par</th>
                    <th style="width: 23%;">Signature</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr><td>&nbsp;</td><td></td><td></td><td></td><td></td></tr>
                <tr class="total-row">
                    <td style="text-align: right;"><strong>TOTAL VERSEMENTS:</strong></td>
                    <td><strong></strong></td>
                    <td colspan="3"></td>
                </tr>
            </tbody>
        </table>
        
        <div class="signature-section">
            <div class="signature-box">
                <p><strong>Caissier(ère):</strong></p>
                <p>Nom: _____________________</p>
                <p>Fonction: _________________</p>
                <div class="signature-line"></div>
                <p style="text-align: center;">Signature et Date</p>
            </div>
            <div class="signature-box">
                <p><strong>Responsable:</strong></p>
                <p>Nom: _____________________</p>
                <p>Fonction: _________________</p>
                <div class="signature-line"></div>
                <p style="text-align: center;">Signature et Date</p>
            </div>
        </div>
        
        <div class="footer">
            <div class="alert-box">
                <h3><span class="alert-icon">⚠</span>AVERTISSEMENT IMPORTANT - FRAUDE ET VOL</h3>
                <p>• Tout versement non enregistré dans ce document sera considéré comme un VOL et fera l'objet de poursuites judiciaires.</p>
                <p>• La non-déclaration d'un versement constitue une APPROPRIATION ILLÉGALE passible de sanctions pénales.</p>
                <p>• Les versements doivent être enregistrés immédiatement. Tout retard injustifié sera considéré comme suspect.</p>
                <p>• Ce document a valeur légale devant les tribunaux. Toute falsification est un CRIME.</p>
            </div>
            <div class="footer-info">
                Document officiel de la Société Coopérative JUGA | Confidentiel | Toute reproduction non autorisée est interdite
            </div>
        </div>
    </div>

    <script>
        function telechargerWord() {
            const content = document.documentElement.outerHTML;
            
            const blob = new Blob([
                '\ufeff',
                '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">',
                '<head><meta charset="utf-8"><title>Tableaux Comptables JUGA</title></head>',
                '<body>',
                document.querySelector('body').innerHTML.replace(/<div class="button-container no-print">.*?<\/div>/s, ''),
                '</body></html>'
            ], {
                type: 'application/msword'
            });
            
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'Tableaux_Comptables_JUGA_Officiel.doc';
            
            document.body.appendChild(link);
            link.click();
            
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            
            alert('✅ Document Word téléchargé avec succès!\n\nVous pouvez maintenant l\'ouvrir avec Microsoft Word ou LibreOffice.');
        }
    </script>
</body>
</html>