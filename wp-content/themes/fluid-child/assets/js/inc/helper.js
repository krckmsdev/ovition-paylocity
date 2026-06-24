// import { TotalCostofAccessories} from './products.js';
import { Accessories } from './Accessories.js';
// import { TransferToCorporate } from './TransferToCorporate.js';
import {portToNewCarrier} from './portToNewCarrier.js';
import {UpgradeMobileDevice} from './UpgradeMobileDevice.js';
import {grabWpUserData} from './products.js';

export const LoadModule = ($) => {
    // if ($('body').hasClass('newdevice')) {
    //     TotalCostofAccessories($);
    // }

    if ($('body').hasClass('upgradedevice')) {
        UpgradeMobileDevice($);
    }

     if ($('body').hasClass('accessories')) {
      Accessories($);
    }

    // if ($('body').hasClass('transfertocorporate')) {
    //     TransferToCorporate($);
    // }
    if ($('body').hasClass('change-carriers')) {
        portToNewCarrier($);
    }

    if ($('body').hasClass('single-product')) {
        grabWpUserData($);
    }
};