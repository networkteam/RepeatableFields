<?php

/**
 * Marker type for the node property type "repeatable".
 *
 * Neos 9 only accepts property types that are either built in or an existing
 * class or interface. Declaring this global interface keeps
 * "type: repeatable" valid, so existing node type configurations work
 * unchanged.
 */
interface repeatable
{
}
