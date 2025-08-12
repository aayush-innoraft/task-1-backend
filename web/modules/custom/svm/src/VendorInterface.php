<?php

declare(strict_types=1);

namespace Drupal\svm;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface defining a vendor entity type.
 */
interface VendorInterface extends ContentEntityInterface, EntityOwnerInterface, EntityChangedInterface {

}
