BEGIN
    DECLARE v_loginEtudiant VARCHAR(64);

    -- Récupérer ou créer l'étudiant en utilisant la fonction recupererEtudiant
    SET v_loginEtudiant = recupererEtudiant(p_numEtudiant, p_nomEtudiant, p_prenomEtudiant);

    -- Vérifier si le login a bien été récupéré
    IF v_loginEtudiant IS NULL THEN
    RETURN 0; -- Erreur si l'étudiant n'a pas pu être récupéré ou créé
END IF;

-- Insérer la ligne dans la table Moyennes
INSERT INTO Moyennes (loginEtudiantMoyenne, numeroRessourceMoyenne, noteMoyenne)
VALUES (v_loginEtudiant, p_numeroRessource, p_note);

-- Vérifier si l'insertion a réussi
IF ROW_COUNT() > 0 THEN
        RETURN 1; -- Succès
ELSE
        RETURN 0; -- Échec de l'insertion
END IF;

ED