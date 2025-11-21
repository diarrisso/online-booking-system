import SwaggerAssetController from './SwaggerAssetController';
import SwaggerController from './SwaggerController';

const Controllers = {
    SwaggerController: Object.assign(SwaggerController, SwaggerController),
    SwaggerAssetController: Object.assign(SwaggerAssetController, SwaggerAssetController),
};

export default Controllers;
