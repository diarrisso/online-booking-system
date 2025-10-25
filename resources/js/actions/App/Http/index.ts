import Controllers from './Controllers';
import Resources from './Resources';

const Http = {
    Controllers: Object.assign(Controllers, Controllers),
    Resources: Object.assign(Resources, Resources),
};

export default Http;
