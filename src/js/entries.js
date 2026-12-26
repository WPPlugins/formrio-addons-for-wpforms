import Entries from "./components/Entries";
import { mount } from "./includes/render";

const app = {
    init: () => {
        const element = document.getElementById('fawpf-entries');
        if (element) {
            mount(<Entries/>, element);
        }
    },
}

app.init();