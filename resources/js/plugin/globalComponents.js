import Button from '../components/form/Button.vue';
import Checkbox from '../components/form/Checkbox.vue';
import CountrySelect from '../components/form/CountrySelect.vue';
import Error from '../components/Error.vue';
import Input from '../components/form/Input.vue';
import PasswordInput from '../components/form/PasswordInput.vue';
import RadioGroup from '../components/form/RadioGroup.vue';
import Select from '../components/form/Select.vue';
import Textarea from '../components/form/Textarea.vue';

/** Components every Vue page can use without importing them. */
const components = {
    Button,
    Checkbox,
    CountrySelect,
    Error,
    Input,
    PasswordInput,
    RadioGroup,
    Select,
    Textarea,
};

export default {
    install(app) {
        Object.entries(components).forEach(([name, component]) => {
            app.component(name, component);
        });
    },
};
