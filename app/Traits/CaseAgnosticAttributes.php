<?php

namespace App\Traits;

trait CaseAgnosticAttributes
{
    /**
     * Set the array of raw attributes with uppercase keys to ensure
     * Oracle lowercase keys match the model's uppercase casts and relations.
     *
     * @param  array  $attributes
     * @param  bool  $sync
     * @return $this
     */
    public function setRawAttributes(array $attributes, $sync = false)
    {
        $newAttributes = [];
        foreach ($attributes as $key => $value) {
            $newAttributes[strtoupper($key)] = $value;
        }
        return parent::setRawAttributes($newAttributes, $sync);
    }

    /**
     * Get an attribute from the model case-insensitively.
     *
     * @param  string  $key
     * @return mixed
     */
    public function getAttribute($key)
    {
        $keyUpper = strtoupper($key);
        $keyLower = strtolower($key);

        if (array_key_exists($keyUpper, $this->attributes)) {
            return parent::getAttribute($keyUpper);
        }
        if (array_key_exists($keyLower, $this->attributes)) {
            return parent::getAttribute($keyLower);
        }

        // Support relations or other dynamic properties
        $result = parent::getAttribute($key);
        if (is_null($result)) {
            $result = parent::getAttribute($keyLower) ?? parent::getAttribute($keyUpper);
        }

        return $result;
    }

    /**
     * Set a given attribute on the model case-insensitively.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return mixed
     */
    public function setAttribute($key, $value)
    {
        $keyUpper = strtoupper($key);
        $keyLower = strtolower($key);

        if (array_key_exists($keyUpper, $this->attributes)) {
            return parent::setAttribute($keyUpper, $value);
        }
        if (array_key_exists($keyLower, $this->attributes)) {
            return parent::setAttribute($keyLower, $value);
        }

        return parent::setAttribute($key, $value);
    }
}
