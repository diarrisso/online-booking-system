import ConfirmablePasswordController from './ConfirmablePasswordController';
import ConfirmedPasswordStatusController from './ConfirmedPasswordStatusController';
import ConfirmedTwoFactorAuthenticationController from './ConfirmedTwoFactorAuthenticationController';
import PasswordController from './PasswordController';
import ProfileInformationController from './ProfileInformationController';
import RecoveryCodeController from './RecoveryCodeController';
import TwoFactorAuthenticatedSessionController from './TwoFactorAuthenticatedSessionController';
import TwoFactorAuthenticationController from './TwoFactorAuthenticationController';
import TwoFactorQrCodeController from './TwoFactorQrCodeController';
import TwoFactorSecretKeyController from './TwoFactorSecretKeyController';

const Controllers = {
    ProfileInformationController: Object.assign(ProfileInformationController, ProfileInformationController),
    PasswordController: Object.assign(PasswordController, PasswordController),
    ConfirmablePasswordController: Object.assign(ConfirmablePasswordController, ConfirmablePasswordController),
    ConfirmedPasswordStatusController: Object.assign(ConfirmedPasswordStatusController, ConfirmedPasswordStatusController),
    TwoFactorAuthenticatedSessionController: Object.assign(TwoFactorAuthenticatedSessionController, TwoFactorAuthenticatedSessionController),
    TwoFactorAuthenticationController: Object.assign(TwoFactorAuthenticationController, TwoFactorAuthenticationController),
    ConfirmedTwoFactorAuthenticationController: Object.assign(ConfirmedTwoFactorAuthenticationController, ConfirmedTwoFactorAuthenticationController),
    TwoFactorQrCodeController: Object.assign(TwoFactorQrCodeController, TwoFactorQrCodeController),
    TwoFactorSecretKeyController: Object.assign(TwoFactorSecretKeyController, TwoFactorSecretKeyController),
    RecoveryCodeController: Object.assign(RecoveryCodeController, RecoveryCodeController),
};

export default Controllers;
