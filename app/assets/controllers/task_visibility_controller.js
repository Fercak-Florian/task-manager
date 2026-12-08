import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    static targets = ["buttonText", "table" ]
     toggle() {
         if (this.hasButtonTextTarget) {
             if (this.buttonTextTarget.innerHTML === "Voir") {
                this.buttonTextTarget.innerHTML = "Masquer";
             } else {
                 this.buttonTextTarget.innerHTML = "Voir"
             }
         }

         if (this.hasTableTarget) {
             this.tableTarget.classList.toggle('d-none')
         }
    }
}
