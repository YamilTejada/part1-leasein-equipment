import assert from 'node:assert/strict'
import test from 'node:test'
import { filterEquipmentByCodes, splitEquipmentCodes } from '../src/equipment/domain/equipment-code.js'

test('pasted spreadsheet lines are trimmed and blank lines are discarded', () => {
  assert.deepEqual(splitEquipmentCodes(' EQ001 \r\n\r\n  eq-a12\n EQ999\r LAP-12 '), [
    'EQ001', 'eq-a12', 'EQ999', 'LAP-12',
  ])
  assert.deepEqual(splitEquipmentCodes(' \n\r\n '), [])
})

test('any literal fragment can match without regard to case', () => {
  const rows = [{ code: 'EQ001' }, { code: 'EQ-A12' }, { code: 'LAP_12' }]

  assert.deepEqual(filterEquipmentByCodes(rows, ['eq', 'lap']), rows)
  assert.deepEqual(filterEquipmentByCodes(rows, ['a12']), [rows[1]])
  assert.deepEqual(filterEquipmentByCodes(rows, []), [])
})

test('percent and underscore match only when they occur in a code', () => {
  const rows = [{ code: 'EQ001' }, { code: 'LAP_12' }, { code: 'LOT%20' }]

  assert.deepEqual(filterEquipmentByCodes(rows, ['_']), [rows[1]])
  assert.deepEqual(filterEquipmentByCodes(rows, ['%']), [rows[2]])
})
