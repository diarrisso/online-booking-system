import AuthController from './AuthController';
import DashboardController from './DashboardController';
import LabResultController from './LabResultController';
import PartnerPortalController from './PartnerPortalController';

const External = {
    PartnerPortalController: Object.assign(PartnerPortalController, PartnerPortalController),
    AuthController: Object.assign(AuthController, AuthController),
    DashboardController: Object.assign(DashboardController, DashboardController),
    LabResultController: Object.assign(LabResultController, LabResultController),
};

export default External;
