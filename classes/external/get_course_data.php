<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_activitydatestatus\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use local_activitydatestatus\local\course_data;

/**
 * External function for loading Activity Date Status course data.
 *
 * @package    local_activitydatestatus
 * @category   external
 * @copyright  2026 Isaias Mendes de Oliveira
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class get_course_data extends external_api {
    /**
     * Describe the input parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course id'),
        ]);
    }

    /**
     * Return the current user's Activity Date Status data for a course.
     *
     * @param int $courseid Course id.
     * @return array<string, mixed>
     */
    public static function execute(int $courseid): array {
        $params = self::validate_parameters(self::execute_parameters(), [
            'courseid' => $courseid,
        ]);

        $course = get_course($params['courseid']);
        $context = \context_course::instance($course->id);
        self::validate_context($context);

        return [
            'items' => course_data::get_for_course((int) $course->id),
            'servernow' => time(),
            'locale' => str_replace('_', '-', current_language()),
        ];
    }

    /**
     * Describe the return value.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        $date = new external_single_structure([
            'timestamp' => new external_value(PARAM_INT, 'Unix timestamp'),
            'label' => new external_value(PARAM_TEXT, 'Date label'),
            'dataid' => new external_value(PARAM_ALPHANUMEXT, 'Moodle activity date identifier'),
            'kind' => new external_value(PARAM_ALPHA, 'Normalised date kind'),
            'exact' => new external_value(PARAM_TEXT, 'User-formatted exact date'),
        ]);

        $item = new external_single_structure([
            'cmid' => new external_value(PARAM_INT, 'Course module id'),
            'dates' => new external_multiple_structure($date),
            'displaymode' => new external_value(PARAM_ALPHA, 'Display mode'),
            'statusstyle' => new external_value(PARAM_ALPHA, 'Status presentation style'),
            'warningseconds' => new external_value(PARAM_INT, 'Warning threshold in seconds'),
            'criticalseconds' => new external_value(PARAM_INT, 'Critical threshold in seconds'),
        ]);

        return new external_single_structure([
            'items' => new external_multiple_structure($item),
            'servernow' => new external_value(PARAM_INT, 'Current server Unix timestamp'),
            'locale' => new external_value(PARAM_RAW_TRIMMED, 'Current Moodle language as a BCP-47 locale'),
        ]);
    }
}
