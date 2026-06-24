import { registerCheckoutFields } from '@woocommerce/blocks-registry';

registerCheckoutFields((checkoutFields) => {
    // Check if the user has the "manager" role
    const userRoles = window?.wcSettings?.currentUser?.roles || [];

    if (userRoles.includes('manager')) {
        // Remove all billing fields for "manager" role
        checkoutFields.billing = {};
    }

    return checkoutFields;
});