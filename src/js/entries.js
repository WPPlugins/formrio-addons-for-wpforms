import Entries from "./components/Entries";

const app = {
    init: () => {
        const element = document.getElementById('fawpf-entries');
        if (element) {
            ReactDOM.render(<Entries/>, element);
        }
    },
}

app.init();