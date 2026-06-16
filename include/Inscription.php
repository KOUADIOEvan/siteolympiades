<div class="Formulaire">
    <h1>📝Inscription des participants</h1>
    <form action="index.php?page=participants" method="post">

    <div class="formule">
        <table>
            <tr>
                <td>Nom :</td>
                <td><input type="text" name="nom" value=""/></td>
                <td>Prénom:</td>
                <td><input type="text" name="nom" value=""/></td>
            </tr>
            <tr>
                <td>Email :</td>
                <td><input type="text" name="nom" value=""/></td>
                <td>Etablissement :</td>
                <td><input type="text" name="nom" value=""/></td>
            </tr>
             <tr>
                <td>Ville :</td>
                <td><input type="text" name="nom" value=""/></td>
                 <td class="formule">
                    <select name="métier">
                        <option value="1">Choissir un métier</option>
                    </select></td>
                
            </tr>
            <tr>
                <th><h3> Tranche d'âge:</h3></th>
                <td><input type="radio" name="age" value="1">16-18 ans  <input type="radio" name="age" value="2">19-22 ans>  <input type="radio" name="age" value="3">23-26 ans></td>
            </tr>
             <tr>
                <th><h3> Loisirs:</h3></th>
                <td class="formule">
                    <input type="checkbox" name="Télévision" value="1">Télévision 
                    <input type="checkbox" name="Sports" value="2">Sports
                    <input type="checkbox" name="Cinéma" value="3">Cinéma
                    <input type="checkbox" name="Lecture" value="4">Lecture
                    <input type="checkbox" name="Internet" value="5">Internet
                    <input type="checkbox" name="Programation" value="6">Programation
                    <input type="checkbox" name="TJeux vidéo" value="1">Jeux vidéo
                    
                </td>
            </tr>
             <tr>
                <th><h3>Métier en compétition:</h3></th>
                <td class="formule">
                    <select name="métier">
                        <option value="1">Choissir un métier</option>
                    </select>
            <tr>
                <th><h3>Description du projet :</h3></th>
                <td><textarea name="Décrivez votre projet" rows="3" cols="25"></textarea></td>
            
            </tr>
            <tr>
                <th><input type="submit" name="envoyer" value="Envoyer"/>
            </tr>


        </table>   
    </div>
    </form>
</div>