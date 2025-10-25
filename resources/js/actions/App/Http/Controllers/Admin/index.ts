import AccessLogsController from './AccessLogsController';
import AccountingExportController from './AccountingExportController';
import AppearanceSettingsController from './AppearanceSettingsController';
import AppointmentController from './AppointmentController';
import DashboardController from './DashboardController';
import DataRetentionController from './DataRetentionController';
import DoctorController from './DoctorController';
import GdprController from './GdprController';
import IntakeFormManagementController from './IntakeFormManagementController';
import InvoiceController from './InvoiceController';
import MedicalCertificateController from './MedicalCertificateController';
import MedicalInventoryController from './MedicalInventoryController';
import MedicalRecordController from './MedicalRecordController';
import NotificationPreferenceController from './NotificationPreferenceController';
import PatientConsentsController from './PatientConsentsController';
import PatientController from './PatientController';
import PatientDocumentController from './PatientDocumentController';
import PatientHistoryController from './PatientHistoryController';
import PatientRegistrationQRController from './PatientRegistrationQRController';
import PaymentController from './PaymentController';
import PrescriptionController from './PrescriptionController';
import PrescriptionTemplateController from './PrescriptionTemplateController';
import RecurringInvoiceController from './RecurringInvoiceController';
import SettingsController from './SettingsController';
import SupplierController from './SupplierController';
import TimeSlotController from './TimeSlotController';
import WaitingRoomController from './WaitingRoomController';

const Admin = {
    MedicalCertificateController: Object.assign(MedicalCertificateController, MedicalCertificateController),
    DashboardController: Object.assign(DashboardController, DashboardController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    PatientController: Object.assign(PatientController, PatientController),
    PatientDocumentController: Object.assign(PatientDocumentController, PatientDocumentController),
    DoctorController: Object.assign(DoctorController, DoctorController),
    TimeSlotController: Object.assign(TimeSlotController, TimeSlotController),
    SettingsController: Object.assign(SettingsController, SettingsController),
    AppearanceSettingsController: Object.assign(AppearanceSettingsController, AppearanceSettingsController),
    MedicalRecordController: Object.assign(MedicalRecordController, MedicalRecordController),
    InvoiceController: Object.assign(InvoiceController, InvoiceController),
    RecurringInvoiceController: Object.assign(RecurringInvoiceController, RecurringInvoiceController),
    PrescriptionController: Object.assign(PrescriptionController, PrescriptionController),
    PatientHistoryController: Object.assign(PatientHistoryController, PatientHistoryController),
    PrescriptionTemplateController: Object.assign(PrescriptionTemplateController, PrescriptionTemplateController),
    AccessLogsController: Object.assign(AccessLogsController, AccessLogsController),
    PatientConsentsController: Object.assign(PatientConsentsController, PatientConsentsController),
    DataRetentionController: Object.assign(DataRetentionController, DataRetentionController),
    WaitingRoomController: Object.assign(WaitingRoomController, WaitingRoomController),
    MedicalInventoryController: Object.assign(MedicalInventoryController, MedicalInventoryController),
    SupplierController: Object.assign(SupplierController, SupplierController),
    PaymentController: Object.assign(PaymentController, PaymentController),
    NotificationPreferenceController: Object.assign(NotificationPreferenceController, NotificationPreferenceController),
    GdprController: Object.assign(GdprController, GdprController),
    AccountingExportController: Object.assign(AccountingExportController, AccountingExportController),
    IntakeFormManagementController: Object.assign(IntakeFormManagementController, IntakeFormManagementController),
    PatientRegistrationQRController: Object.assign(PatientRegistrationQRController, PatientRegistrationQRController),
};

export default Admin;
