let form=document.getElementById("form");
form.addEventListener("submit" , verifier);
let e1=document.querySelector(".erreur1");
let e2=document.querySelector(".erreur2");
let e3=document.querySelector(".erreur3");
let e4=document.querySelector(".erreur4");
function verifier(e){
    e1.innerHTML = "";
    e2.innerHTML = "";
    e3.innerHTML = "";
    e4.innerHTML = "";
let valid = true;
    let nom=document.getElementById("nom").value.trim();
    let cat=document.getElementById("categorie").value.trim();
    let q=document.getElementById("quantite").value;
    let prix=document.getElementById("prix").value;

     if (nom === "") {
        e1.innerHTML = "Le nom du produit est obligatoire";
        valid = false;
    }

    
    if (cat === "") {
        e2.innerHTML = "La catégorie est obligatoire";
        valid = false;
    }
    if (q < 0 || isNaN(q)) {
        e3.innerHTML = "La quantité doit être ≥ 0";
        valid = false;
    }

    if (prix <= 0 || isNaN(prix)) {
        e4.innerHTML = "Le prix doit être > 0";
        valid = false;
    }
if (!valid) {
        e.preventDefault();
    }
}
