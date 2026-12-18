
CREATE TABLE menus (
    code    TEXT PRIMARY KEY,
    libelle TEXT NOT NULL,
    prix    INTEGER NOT NULL         
);

CREATE TABLE reservations (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    client           TEXT    NOT NULL,
    menu             TEXT    NOT NULL REFERENCES menus(code),
    couverts         INTEGER NOT NULL,  
    date_debut       TEXT    NOT NULL,
    date_fin         TEXT    NOT NULL,
    montant          INTEGER NOT NULL,   
    statut           TEXT    NOT NULL DEFAULT 'confirmee'
                     CHECK (statut IN ('confirmee', 'annulee')),
    date_reservation TEXT    NOT NULL,   
    date_annulation  TEXT,              
    remboursement    INTEGER NOT NULL DEFAULT 0
);
